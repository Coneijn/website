<?php
$log_file = 'spencer_ultimate_roadmap.txt';
$status_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['features'])) {
    $timestamp = date("Y-m-d H:i:s");
    $selected = $_POST['features'];
    $total = $_POST['total_hidden'];
    
    $entry = "=== ULTIMATE ROADMAP SELECTION ($timestamp) ===\n";
    foreach ($selected as $feature) { $entry .= "- " . htmlspecialchars($feature) . "\n"; }
    $entry .= "INVESTMENT: $" . number_format($total) . " USD\n";
    $entry .= "================================================\n\n";

    file_put_contents($log_file, $entry, FILE_APPEND);
    $status_message = "<div class='alert'>Roadmap Synchronized. Alexis will begin provisioning the GHL Snapshots.</div>";
}

$menu = [
    // --- FOUNDATION (The $4,500 Base) ---
    [
        "cat" => "Infrastructure",
        "title" => "🏢 Multi-vendor & Partner Accounts",
        "cost" => 2250,
        "fixed" => true,
        "quote" => "“I plan on rolling this platform out to users outside of the organization so they can pay us to use the platform.”",
        "desc" => "Independent account architecture for partner data isolation and independent management."
    ],
    [
        "cat" => "Financials",
        "title" => "💰 Buyer Payment Portal & Amortization",
        "cost" => 2250,
        "fixed" => true,
        "quote" => "“I also want to be able to track clients payments in the portal... they can see the amortization.”",
        "desc" => "Buyer logins with live payment tracking and financial charts."
    ],
    // --- MARKET INTELLIGENCE ---
    [
        "cat" => "Lead Generation",
        "title" => "🗺️ Interactive Buyer Map & Lead Rescue",
        "cost" => 1200,
        "quote" => "“I like the idea of a buyers map... if a user types in a zip code we don’t have, give them a prompt to collect info.”",
        "desc" => "Heat map of buyer demand + 'Lead Rescue' forms to capture data when inventory is missing."
    ],
    // --- BRANDING & TRUST ---
    [
        "cat" => "Branding",
        "title" => "👤 'Direct-to-Owner' Kit & Social Proof",
        "cost" => 500,
        "quote" => "“An image of the owner, a little bio... Also a place on the homepage showing '890 clients looking for houses'.”",
        "desc" => "Owner profiles with bios/photos + Live homepage counters (properties sold, active buyers)."
    ],
    // --- INVENTORY ---
    [
        "cat" => "Marketplace",
        "title" => "🏠 Rental Catalog",
        "cost" => 800,
        "quote" => "“Do we want a tab that says for rent?”",
        "desc" => "Dedicated rental marketplace page."
    ],
    // --- OPERATIONS ---
    [
        "cat" => "Communications",
        "title" => "📞 Partner Phone Management (Snapshot Method)",
        "cost" => 900,
        "quote" => "“I plan on giving each 'owner' a phone number so that we can track their calls... and charge them.”",
        "desc" => "Provisioning of local partner numbers via managed GHL Snapshots for tracking and rebilling."
    ],
    // --- THE GIFT ---
    [
        "cat" => "Complimentary",
        "title" => "🔍 Partner SEO & Metadata Dashboard",
        "cost" => 0,
        "fixed" => true,
        "readonly" => true,
        "gift" => true,
        "quote" => "“Are we able to guide them to put in their own meta tags... like fill it in or a little tutorial.”",
        "desc" => "Self-service tool for partners to manage their own property rankings and image data."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dueño a Dueño | The Complete Vision</title>
    <style>
        :root { --gold: #c5a059; --bg: #000; --card: #121212; --border: #222; }
        body { background: var(--bg); color: #fff; font-family: 'Inter', sans-serif; padding: 50px 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        header { text-align: center; border-bottom: 2px solid var(--gold); padding-bottom: 30px; margin-bottom: 50px; }
        h1 { color: var(--gold); font-size: 2.2em; text-transform: uppercase; letter-spacing: 5px; margin: 0; }
        .label { color: var(--gold); font-size: 0.7em; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 10px; }
        
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 30px; margin-bottom: 20px; position: relative; transition: 0.3s; }
        .card:hover { border-color: var(--gold); }
        .card.locked { border-left: 6px solid var(--gold); }
        
        .row { display: flex; justify-content: space-between; align-items: center; }
        .title { font-size: 1.3em; font-weight: 700; color: #fff; }
        .price { color: var(--gold); font-family: monospace; font-size: 1.4em; }
        .quote { font-style: italic; color: #666; margin: 15px 0; font-size: 0.9em; padding-left: 15px; border-left: 2px solid #222; }
        .desc { color: #999; font-size: 0.9em; line-height: 1.5; }
        
        .check { display: flex; align-items: center; cursor: pointer; }
        input[type="checkbox"] { width: 22px; height: 22px; accent-color: var(--gold); margin-right: 20px; }
        .tag { background: var(--gold); color: #000; padding: 2px 10px; font-size: 0.7em; font-weight: 900; border-radius: 4px; margin-left: 15px; }

        .footer { position: sticky; bottom: 30px; background: rgba(0,0,0,0.95); padding: 30px; border: 1px solid var(--gold); border-radius: 15px; display: flex; justify-content: space-between; align-items: center; backdrop-filter: blur(10px); }
        .total { font-size: 1.8em; font-weight: 800; }
        button { background: var(--gold); color: #000; border: none; padding: 18px 45px; font-weight: 900; cursor: pointer; border-radius: 8px; text-transform: uppercase; }
        button:hover { background: #fff; }
        .alert { background: #1a332a; color: #74c69d; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Dueño a Dueño</h1>
        <p style="color:#555; text-transform:uppercase; letter-spacing:2px;">Complete Phase 2 Selection Roadmap</p>
    </header>

    <?php echo $status_message; ?>

    <form method="POST">
        <?php foreach ($menu as $item): ?>
            <div class="card <?php echo isset($item['fixed']) ? 'locked' : ''; ?>">
                <span class="label"><?php echo $item['cat']; ?></span>
                <div class="row">
                    <label class="check">
                        <input type="checkbox" name="features[]" value="<?php echo $item['title']; ?>" 
                               data-cost="<?php echo $item['cost']; ?>"
                               <?php echo isset($item['fixed']) ? 'checked' : ''; ?>
                               <?php echo isset($item['readonly']) ? 'onclick="return false;"' : 'onchange="recalc()"'; ?>>
                        <span class="title"><?php echo $item['title']; ?></span>
                        <?php if(isset($item['gift'])) echo '<span class="tag">COMPLIMENTARY</span>'; ?>
                    </label>
                    <span class="price">$<?php echo number_format($item['cost']); ?></span>
                </div>
                <p class="quote"><?php echo $item['quote']; ?></p>
                <p class="desc"><?php echo $item['desc']; ?></p>
            </div>
        <?php endforeach; ?>

        <div class="footer">
            <div class="total">Grand Total: <span id="viewTotal" style="color: var(--gold);">$4,500</span></div>
            <input type="hidden" name="total_hidden" id="total_hidden" value="4500">
            <button type="submit">Confirm Phase 2 Plan</button>
        </div>
    </form>
</div>

<script>
    function recalc() {
        let total = 0;
        document.querySelectorAll('input[type="checkbox"]:checked').forEach(cb => {
            total += parseInt(cb.dataset.cost);
        });
        document.getElementById('viewTotal').innerText = '$' + total.toLocaleString();
        document.getElementById('total_hidden').value = total;
    }
    window.onload = recalc;
</script>

</body>
</html>