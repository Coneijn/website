// --- GLOBAL STATE ---
let currentUserId = null;
let currentUserName = '';
let statusInterval = null;
// Removed sessionTimerInterval

// --- EVENT LISTENERS ---
document.addEventListener('DOMContentLoaded', () => {
    loadUsers();
    
    document.getElementById('login-form').addEventListener('submit', handleLogin);
    document.getElementById('logout-btn').addEventListener('click', handleLogout);
    
    // Action buttons are initialized after login
});

// --- CORE FUNCTIONS ---

// Handles the "login" process entirely in the frontend
function handleLogin(e) {
    e.preventDefault();
    const userSelect = document.getElementById('user-select');
    const selectedOption = userSelect.options[userSelect.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        currentUserId = selectedOption.value;
        currentUserName = selectedOption.text;
        
        // Verify the element exists before trying to modify it
        const userNameDisplay = document.getElementById('user-name-display');
        if (userNameDisplay) {
            userNameDisplay.textContent = currentUserName;
        } else {
            console.error("Fatal Error: Element with ID 'user-name-display' was not found.");
            // Stop execution if the UI is broken
            return; 
        }
        
        // Update UI
        document.getElementById('login-container').style.display = 'none';
        document.getElementById('main-container').style.display = 'block';
        
        // Initialize the rest of the app
        initializeAppComponents();
    }
}

// Handles "logout" by resetting the frontend state
function handleLogout() {
    // Reset state
    currentUserId = null;
    currentUserName = '';
    
    // Stop timers
    if (statusInterval) clearInterval(statusInterval);
    
    // Reset UI
    document.getElementById('main-container').style.display = 'none';
    document.getElementById('login-container').style.display = 'block';
    document.getElementById('action-error').textContent = '';
    document.getElementById('current-status-text').textContent = '--';
    document.getElementById('session-timer').textContent = ''; // Modified
}

// Sets up event listeners for the main app
function initializeAppComponents() {
    document.getElementById('punch-in-btn').addEventListener('click', () => handlePunchAction('punch_in'));
    document.getElementById('punch-out-btn').addEventListener('click', () => handlePunchAction('punch_out'));
    document.getElementById('break-start-btn').addEventListener('click', () => handlePunchAction('break_start'));
    document.getElementById('break-end-btn').addEventListener('click', () => handlePunchAction('break_end'));

    document.getElementById('team-search').addEventListener('input', filterTeamList);

    const tabLinks = document.querySelectorAll('.tab-link');
    tabLinks.forEach(link => {
        link.addEventListener('click', () => {
            const tabId = link.getAttribute('data-tab');
            document.querySelectorAll('.tab-content, .tab-link').forEach(el => el.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            link.classList.add('active');
        });
    });

    // Start real-time updates
    updateStatus();
    statusInterval = setInterval(updateStatus, 5000);
}

// --- API FUNCTIONS ---

// Loads the user list for the login dropdown
async function loadUsers() {
    try {
        const response = await fetch('api/get_users.php');
        if (!response.ok) throw new Error('Server response was not ok.');
        
        const users = await response.json();
        const userSelect = document.getElementById('user-select');
        
        userSelect.innerHTML = '<option value="" disabled selected>Select your name</option>';
        users.forEach(user => {
            const option = document.createElement('option');
            option.value = user.id;
            option.textContent = user.name;
            userSelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error loading users:', error);
        document.getElementById('user-select').innerHTML = '<option value="" disabled>Error loading users</option>';
    }
}

// Sends a punch action with the user ID to the backend
async function handlePunchAction(action) {
    const actionError = document.getElementById('action-error');
    actionError.textContent = '';
    if (!currentUserId) {
        actionError.textContent = 'No user selected.';
        return;
    }

    const buttons = document.querySelectorAll('.action-buttons button');
    buttons.forEach(btn => btn.disabled = true);
    document.getElementById('current-status-text').textContent = 'Processing...';

    try {
        const response = await fetch('api/punch_actions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action, userId: currentUserId }) 
        });
        const result = await response.json();
        if (!result.success) {
            actionError.textContent = result.message || 'The action could not be completed.';
        }
    } catch (error) {
        console.error('Punch action error:', error);
        actionError.textContent = 'Connection error.';
    } finally {
        await updateStatus();
    }
}

// Fetches status for the user and the team
async function updateStatus() {
    if (!currentUserId) return; // Don't update if no user is selected
    try {
        const response = await fetch(`api/status_updater.php?userId=${currentUserId}`);
        const data = await response.json();

        if (data.error) throw new Error(data.error);

        document.getElementById('action-error').textContent = '';

        updateCurrentUserUI(data.currentUser);
        updateTeamUI(data.teamStatus);

    } catch (error) {
        console.error('Error updating status:', error);
    }
}

// --- UI UPDATE FUNCTIONS ---

function updateCurrentUserUI(currentUser) {
    if (!currentUser) return;

    const statusMap = {
        working: { text: 'Working', class: 'status-working' },
        on_break: { text: 'On Break', class: 'status-on-break' },
        logged_out: { text: 'Logged Out', class: 'status-logged-out' }
    };

    const statusInfo = statusMap[currentUser.status] || statusMap.logged_out;
    const statusTextEl = document.getElementById('current-status-text');
    statusTextEl.textContent = statusInfo.text;
    statusTextEl.className = 'status-badge ' + statusInfo.class;

    document.getElementById('punch-in-btn').disabled = currentUser.status !== 'logged_out';
    document.getElementById('punch-out-btn').disabled = currentUser.status === 'logged_out' || currentUser.status === 'on_break';
    document.getElementById('break-start-btn').disabled = currentUser.status !== 'working';
    document.getElementById('break-end-btn').disabled = currentUser.status !== 'on_break';
    
    // --- TIMER LOGIC REPLACED ---
    const lastActionEl = document.getElementById('session-timer');
    if (currentUser.sessionStartTime) {
        lastActionEl.textContent = `Last action at: ${formatTime(currentUser.sessionStartTime)}`;
    } else {
        lastActionEl.textContent = '';
    }
}

function updateTeamUI(teamStatus) {
    const listContainer = document.getElementById('team-status-list');
    listContainer.innerHTML = ''; 

    if (!teamStatus || teamStatus.length === 0) {
        listContainer.innerHTML = '<p class="loader">There are no team members.</p>';
        return;
    }
    
    const statusMap = {
        working: { text: 'Online' },
        on_break: { text: 'On Break' },
        logged_out: { text: 'Offline' }
    };

    teamStatus.forEach(member => {
        const statusInfo = statusMap[member.status] || statusMap.logged_out;
        const initials = member.name.split(' ').map(n => n[0]).join('').substring(0, 2);

        const memberDiv = document.createElement('div');
        memberDiv.className = 'team-member';
        memberDiv.setAttribute('data-name', member.name.toLowerCase());
        memberDiv.setAttribute('data-status', member.status);

        memberDiv.innerHTML = `
            <div class="member-avatar">${initials}</div>
            <div class="member-details">
                <p class="member-name">${member.name}</p>
                <span class="status-badge ${'status-' + member.status}">${statusInfo.text}</span>
            </div>
        `;
        listContainer.appendChild(memberDiv);
    });
}

function filterTeamList(e) {
    const searchTerm = e.target.value.toLowerCase();
    const members = document.querySelectorAll('.team-member');
    members.forEach(member => {
        const name = member.getAttribute('data-name');
        if (name.includes(searchTerm)) {
            member.style.display = 'flex';
        } else {
            member.style.display = 'none';
        }
    });
}

// --- NEW HELPER FUNCTION ---
// Formats a MySQL DATETIME string into a readable local time
function formatTime(dateTimeString) {
    if (!dateTimeString) return '--';
    
    const isoDateTime = dateTimeString.replace(' ', 'T') + 'Z';
    const date = new Date(isoDateTime);

    if (isNaN(date.getTime())) {
        console.error("Invalid time format received:", dateTimeString);
        return 'Invalid time';
    }

    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
}

// --- TIMER FUNCTIONS REMOVED ---

