<?php
// PHP logic remains intact
define('CSV_FILE', 'responses.csv');
define('PASSWORD', 'spencer2025'); 
$is_submitted = false;
$submission_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $pain_points = isset($_POST['pain_points']) ? trim($_POST['pain_points']) : '';
    $access_info = isset($_POST['access_info']) ? trim($_POST['access_info']) : '';
    $additional_info = isset($_POST['additional_info']) ? trim($_POST['additional_info']) : '';
    
    if (!empty($name) && !empty($email) && !empty($pain_points)) {
        $timestamp = date('Y-m-d H:i:s');
        $data = [$timestamp, $name, $email, $role, str_replace(["\r\n", "\n", "\r"], ' | ', $pain_points), $access_info, str_replace(["\r\n", "\n", "\r"], ' | ', $additional_info), $_SERVER['REMOTE_ADDR']];
        if (!file_exists(CSV_FILE)) { $header = ['Timestamp', 'Name', 'Email', 'Role', 'Pain Points', 'Access Info', 'Additional Info', 'IP Address']; $file = fopen(CSV_FILE, 'w'); fputcsv($file, $header); fclose($file); }
        $file = fopen(CSV_FILE, 'a'); fputcsv($file, $data); fclose($file);
        $is_submitted = true;
    }
}
$show_form = true;
if (!empty(PASSWORD))
    if( $_GET['access'] !== PASSWORD) { $show_form = false; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spencer's Buyers House - Strategic Roadmap</title>
    <style>
        :root {
            --bg-dark: #020617;
            --card-bg: #0f172a;
            --accent-primary: #38bdf8;
            --accent-secondary: #818cf8;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --success: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-dark); color: var(--text-main); overflow: hidden; }

        .presentation-container { height: 100vh; width: 100vw; position: relative; }
        .slide { display: none; height: 100vh; width: 100vw; padding: 2rem; position: absolute; top: 0; left: 0; }
        .slide.active { display: flex; flex-direction: column; justify-content: center; align-items: center; animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .content-wrapper {
            max-width: 1050px; width: 95%; background: var(--card-bg); padding: 3rem;
            border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1); overflow-y: auto; max-height: 85vh;
        }

        h1 { font-size: 2.8rem; color: var(--accent-primary); line-height: 1.1; margin-bottom: 1rem; text-align: center; }
        h2 { font-size: 2rem; color: var(--accent-primary); margin-bottom: 1.5rem; border-left: 4px solid var(--accent-secondary); padding-left: 15px; }
        h3 { color: var(--accent-secondary); margin: 1.5rem 0 0.5rem; }
        p { font-size: 1.1rem; line-height: 1.6; color: var(--text-dim); margin-bottom: 1rem; }
        ul { list-style: none; margin-bottom: 1rem; }
        ul li { position: relative; padding-left: 1.5rem; margin-bottom: 0.5rem; color: var(--text-dim); }
        ul li::before { content: "•"; position: absolute; left: 0; color: var(--accent-primary); font-weight: bold; }

        /* Pricing Table */
        .price-table { width: 100%; border-collapse: collapse; margin-top: 1rem; background: rgba(0,0,0,0.2); border-radius: 12px; overflow: hidden; }
        .price-table th { background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); padding: 1.2rem; text-align: left; }
        .price-table td { padding: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .highlight-badge { background: var(--accent-primary); color: var(--bg-dark); padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }

        .nav-controls { position: fixed; bottom: 1.5rem; display: flex; gap: 1rem; z-index: 100; }
        .btn-nav { background: var(--accent-primary); color: var(--bg-dark); padding: 0.7rem 1.5rem; border-radius: 50px; font-weight: 700; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; }
        .btn-nav:disabled { opacity: 0.3; }
        .progress-bar { position: fixed; top: 0; left: 0; height: 5px; background: linear-gradient(to right, var(--accent-primary), var(--accent-secondary)); transition: width 0.3s; z-index: 1000; }
    </style>
</head>
<body>

    <?php if (!$show_form): ?>
        <div class="slide active">
            <div class="content-wrapper" style="text-align: center;">
                <h1>Access Protected</h1>
                <form method="GET">
                    <input type="password" name="access" placeholder="Enter Access Code" required style="max-width:300px; padding: 1rem; margin: 2rem 0; background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; text-align: center;">
                    <br>
                    <button type="submit" class="btn-nav">Unlock Strategy</button>
                </form>
            </div>
        </div>
    <?php else: ?>

    <div class="progress-bar" id="progress"></div>

    <div class="presentation-container">
        
        <section class="slide active">
            <div class="content-wrapper" style="text-align: center;">
                <p style="color: var(--accent-primary); font-weight: bold; letter-spacing: 3px;">STRATEGIC ROADMAP</p>
                <h1>Automate Buyer Acquisition & Scale Operations</h1>
                <p style="font-size: 1.4rem;">A Tailored System for <strong>Spencer's Buyers House</strong></p>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <h2>📋 The Diagnosis</h2>
                <p>Your business is at a critical scaling point. Currently, friction exists due to <strong>scattered tools</strong>:</p>
                <ul>
                    <li><strong>Fragmented Data:</strong> REsimpli is great for CRM, but lacks a front-end lead "Command Center."</li>
                    <li><strong>The Tally AI Gap:</strong> AI calls are happening, but data doesn't trigger automated nurturing.</li>
                    <li><strong>Manual Overhead:</strong> Too much time is spent on follow-ups that should be 100% automated.</li>
                </ul>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <h2>🚀 Phase 1: Automation Foundations</h2>
                <p>Establishing the core infrastructure for immediate lead conversion.</p>
                <ul>
                    <li><strong>GHL Migration:</strong> Unified CRM and Communication Hub setup.</li>
                    <li><strong>Lead Capture:</strong> Custom forms for Buyers/Sellers with instant triggers.</li>
                    <li><strong>The Nurture Engine:</strong> Automated SMS/Email sequences for 90 days.</li>
                    <li><strong>Appointment Sync:</strong> Seamless calendar integration for your closings.</li>
                </ul>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <h2>🛠️ Advanced Ecosystem</h2>
                <h3>Phase 2: Seller Portal</h3>
                <p>A branded area where sellers upload properties and documentation directly into your pipeline.</p>
                <h3>Phase 3: AI Agents</h3>
                <p>Implementing intelligent bots to qualify budget and motivation 24/7 without human intervention.</p>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <h2>💰 Investment Roadmap</h2>
                <p>A flexible, performance-driven pricing model designed for your daily operation.</p>
                
                <table class="price-table">
                    <thead>
                        <tr>
                            <th>Phase</th>
                            <th>Deliverables</th>
                            <th>Investment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Phase 1: Foundations</strong><br>
                                <span class="highlight-badge">Weekly Retainer</span>
                            </td>
                            <td>CRM Setup, Automation, SMS/Email Engine, & Calendar Sync.</td>
                            <td style="color: var(--text-main); font-weight: bold;">$400 / Week<br><small style="font-weight: 400; opacity: 0.6;">Operational Fee</small></td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Phase 2 & 3</strong><br>
                                <span class="highlight-badge">Project Based</span>
                            </td>
                            <td>Seller Portal, AI Agents, and API Custom Integration.</td>
                            <td style="color: var(--text-main); font-weight: bold;">To Be Quoted<br><small style="font-weight: 400; opacity: 0.6;">Per requirement</small></td>
                        </tr>
                    </tbody>
                </table>
                <p style="margin-top: 1.5rem; font-size: 0.9rem; color: var(--accent-secondary);">* Third-party costs (GHL, Twilio, OpenAI) are billed separately based on usage.</p>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <h2>👥 Your Scaling Partners</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px;">
                        <h3 style="margin-top:0;">Alexis</h3>
                        <p><strong>Automation Architect</strong></p>
                        <p>Specialist in full stack development and technical integration with 10+ years of experience.</p>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px;">
                        <h3 style="margin-top:0;">Kenny</h3>
                        <p><strong>Strategic Partner</strong></p>
                        <p>The bridge between the technology and your business vision.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="slide">
            <div class="content-wrapper">
                <?php if ($is_submitted): ?>
                    <div style="text-align: center; padding: 3rem;">
                        <h2 style="color: var(--success); border:none;">✅ Audit Requested</h2>
                        <p>We've received your info. We'll be in touch within 48 hours.</p>
                    </div>
                <?php else: ?>
                    <h2>📝 Claim Your Systems Audit</h2>
                    <form method="POST">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <input type="text" name="name" placeholder="Full Name" required style="padding: 1rem; background: rgba(0,0,0,0.2); border: 1px solid #334155; color: white; border-radius: 8px;">
                            <input type="email" name="email" placeholder="Work Email" required style="padding: 1rem; background: rgba(0,0,0,0.2); border: 1px solid #334155; color: white; border-radius: 8px;">
                        </div>
                        <textarea name="pain_points" placeholder="What are your 3 main scaling bottlenecks?" rows="4" required style="width:100%; padding: 1rem; background: rgba(0,0,0,0.2); border: 1px solid #334155; color: white; border-radius: 8px; margin-bottom: 1rem;"></textarea>
                        <button type="submit" class="btn-nav" style="width: 100%;">🚀 Launch Strategic Audit</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

    </div>

    <div class="nav-controls">
        <button class="btn-nav" id="prevBtn" onclick="changeSlide(-1)">Previous</button>
        <button class="btn-nav" id="nextBtn" onclick="changeSlide(1)">Next</button>
    </div>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const progress = document.getElementById('progress');
        function updateSlide() {
            slides.forEach((s, i) => { s.classList.remove('active'); if(i === currentSlide) s.classList.add('active'); });
            progress.style.width = (currentSlide / (slides.length - 1)) * 100 + '%';
            document.getElementById('prevBtn').disabled = currentSlide === 0;
            document.getElementById('nextBtn').style.visibility = currentSlide === slides.length - 1 ? 'hidden' : 'visible';
        }
        function changeSlide(n) { currentSlide += n; updateSlide(); }
        updateSlide();
        document.addEventListener('keydown', (e) => {
            if (e.key === "ArrowRight") changeSlide(1);
            if (e.key === "ArrowLeft") changeSlide(-1);
        });
    </script>
    <?php endif; ?>
</body>
</html>