<?php
// Name of the CSV file to save the data
$csvFile = 'city_data.csv';

// Options for the checkboxes
$options = [
    'absentee' => 'Absentee',
    'absentee_out_of_state' => 'Absentee Out of State',
    'cash_buyer' => 'Cash Buyer',
    'vacant' => 'Vacant',
    'senior_owners' => 'Senior Owners',
    'high_equity' => 'High Equity'
];

// Associative array of cities and their counties in North Carolina.
$cities_with_counties = [
    "Aberdeen" => "Moore", "Advance" => "Davie", "Ahoskie" => "Hertford", "Alamance" => "Alamance", "Albemarle" => "Stanly",
    "Alliance" => "Pamlico", "Andrews" => "Cherokee", "Angier" => "Harnett", "Ansonville" => "Anson", "Apex" => "Wake",
    "Arapahoe" => "Pamlico", "Archdale" => "Randolph", "Asheboro" => "Randolph", "Asheville" => "Buncombe", "Atkinson" => "Pender",
    "Atlantic Beach" => "Carteret", "Aulander" => "Bertie", "Aurora" => "Beaufort", "Autryville" => "Sampson", "Ayden" => "Pitt",
    "Badin" => "Stanly", "Bailey" => "Nash", "Bakersville" => "Mitchell", "Bald Head Island" => "Brunswick", "Banner Elk" => "Avery",
    "Bath" => "Beaufort", "Bayboro" => "Pamlico", "Beaufort" => "Carteret", "Beech Mountain" => "Avery", "Belhaven" => "Beaufort",
    "Belmont" => "Gaston", "Benson" => "Johnston", "Bessemer City" => "Gaston", "Bethania" => "Forsyth", "Bethel" => "Pitt",
    "Beulaville" => "Duplin", "Biltmore Forest" => "Buncombe", "Biscoe" => "Montgomery", "Black Creek" => "Wilson",
    "Black Mountain" => "Buncombe", "Bladenboro" => "Bladen", "Blowing Rock" => "Watauga", "Boiling Spring Lakes" => "Brunswick",
    "Boiling Springs" => "Cleveland", "Bolivia" => "Brunswick", "Bolton" => "Columbus", "Boone" => "Watauga", "Boonville" => "Yadkin",
    "Bostic" => "Rutherford", "Brevard" => "Transylvania", "Bridgeton" => "Craven", "Broadway" => "Lee", "Bryson City" => "Swain",
    "Bunn" => "Franklin", "Burgaw" => "Pender", "Burlington" => "Alamance", "Burnsville" => "Yancey", "Butner" => "Granville",
    "Calabash" => "Brunswick", "Calypso" => "Duplin", "Cameron" => "Moore", "Candor" => "Montgomery", "Canton" => "Haywood",
    "Cape Carteret" => "Carteret", "Carolina Beach" => "New Hanover", "Carolina Shores" => "Brunswick", "Carrboro" => "Orange",
    "Carthage" => "Moore", "Cary" => "Wake", "Casar" => "Cleveland", "Cashiers" => "Jackson", "Castalia" => "Nash", "Catawba" => "Catawba",
    "Chadbourn" => "Columbus", "Chapel Hill" => "Orange", "Charlotte" => "Mecklenburg", "Cherryville" => "Gaston", "China Grove" => "Rowan",
    "Claremont" => "Catawba", "Clarkton" => "Bladen", "Clayton" => "Johnston", "Clemmons" => "Forsyth", "Cleveland" => "Rowan",
    "Clinton" => "Sampson", "Clyde" => "Haywood", "Coats" => "Harnett", "Cofield" => "Hertford", "Colerain" => "Bertie",
    "Columbia" => "Tyrrell", "Columbus" => "Polk", "Concord" => "Cabarrus", "Conetoe" => "Edgecombe", "Connelly Springs" => "Burke",
    "Conover" => "Catawba", "Conway" => "Northampton", "Cooleemee" => "Davie", "Cornelius" => "Mecklenburg", "Cramerton" => "Gaston",
    "Creedmoor" => "Granville", "Dallas" => "Gaston", "Danbury" => "Stokes", "Davidson" => "Mecklenburg", "Denton" => "Davidson",
    "Denver" => "Lincoln", "Dillsboro" => "Jackson", "Dobson" => "Surry", "Dover" => "Craven", "Drexel" => "Burke", "Dublin" => "Bladen",
    "Dunn" => "Harnett", "Durham" => "Durham", "East Bend" => "Yadkin", "Eastover" => "Cumberland", "East Spencer" => "Rowan",
    "Eden" => "Rockingham", "Edenton" => "Chowan", "Elizabeth City" => "Pasquotank", "Elizabethtown" => "Bladen", "Elkin" => "Surry",
    "Ellenboro" => "Rutherford", "Ellerbe" => "Richmond", "Elm City" => "Wilson", "Elon" => "Alamance", "Emerald Isle" => "Carteret",
    "Enfield" => "Halifax", "Erwin" => "Harnett", "Fair Bluff" => "Columbus", "Fairmont" => "Robeson", "Faison" => "Duplin",
    "Faith" => "Rowan", "Falcon" => "Cumberland", "Falkland" => "Pitt", "Fallston" => "Cleveland", "Farmville" => "Pitt",
    "Fayetteville" => "Cumberland", "Flat Rock" => "Henderson", "Fletcher" => "Henderson", "Forest City" => "Rutherford",
    "Fountain" => "Pitt", "Four Oaks" => "Johnston", "Franklin" => "Macon", "Franklinton" => "Franklin", "Franklinville" => "Randolph",
    "Fremont" => "Wayne", "Fuquay-Varina" => "Wake", "Gamewell" => "Caldwell", "Garland" => "Sampson", "Garner" => "Wake",
    "Gaston" => "Northampton", "Gastonia" => "Gaston", "Gatesville" => "Gates", "Gibson" => "Scotland", "Gibsonville" => "Guilford",
    "Glen Alpine" => "Burke", "Godwin" => "Cumberland", "Goldsboro" => "Wayne", "Goldston" => "Chatham", "Graham" => "Alamance",
    "Granite Falls" => "Caldwell", "Granite Quarry" => "Rowan", "Green Level" => "Alamance", "Greenevers" => "Duplin",
    "Greensboro" => "Guilford", "Greenville" => "Pitt", "Grifton" => "Pitt", "Grimesland" => "Pitt", "Grover" => "Cleveland",
    "Halifax" => "Halifax", "Hamilton" => "Martin", "Hamlet" => "Richmond", "Harmony" => "Iredell", "Harrells" => "Sampson",
    "Harrisburg" => "Cabarrus", "Havelock" => "Craven", "Haw River" => "Alamance", "Hayesville" => "Clay", "Henderson" => "Vance",
    "Hendersonville" => "Henderson", "Hertford" => "Perquimans", "Hickory" => "Catawba", "Hiddenite" => "Alexander", "High Point" => "Guilford",
    "Highlands" => "Macon", "Hildebran" => "Burke", "Hillsborough" => "Orange", "Hobgood" => "Halifax", "Hoffman" => "Richmond",
    "Holden Beach" => "Brunswick", "Holly Ridge" => "Onslow", "Holly Springs" => "Wake", "Hookerton" => "Greene", "Hope Mills" => "Cumberland",
    "Hot Springs" => "Madison", "Hudson" => "Caldwell", "Huntersville" => "Mecklenburg", "Indian Trail" => "Union", "Jackson" => "Northampton",
    "Jacksonville" => "Onslow", "Jamestown" => "Guilford", "Jamesville" => "Martin", "Jefferson" => "Ashe", "Jonesville" => "Yadkin",
    "Kannapolis" => "Cabarrus", "Kenansville" => "Duplin", "Kenly" => "Johnston", "Kernersville" => "Forsyth", "Kill Devil Hills" => "Dare",
    "King" => "Stokes", "Kings Mountain" => "Cleveland", "Kinston" => "Lenoir", "Kittrell" => "Vance", "Kitty Hawk" => "Dare",
    "Knightdale" => "Wake", "Kure Beach" => "New Hanover", "La Grange" => "Lenoir", "Lake Lure" => "Rutherford", "Lake Park" => "Union",
    "Lake Waccamaw" => "Columbus", "Lansing" => "Ashe", "Lasker" => "Northampton", "Lattimore" => "Cleveland", "Laurel Park" => "Henderson",
    "Laurinburg" => "Scotland", "Lawndale" => "Cleveland", "Leland" => "Brunswick", "Lenoir" => "Caldwell", "Lewiston Woodville" => "Bertie",
    "Lewisville" => "Forsyth", "Lexington" => "Davidson", "Liberty" => "Randolph", "Lilesville" => "Anson", "Lillington" => "Harnett",
    "Lincolnton" => "Lincoln", "Linden" => "Cumberland", "Littleton" => "Halifax", "Locust" => "Stanly", "Long View" => "Burke",
    "Louisburg" => "Franklin", "Lowell" => "Gaston", "Lucama" => "Wilson", "Lumber Bridge" => "Robeson", "Lumberton" => "Robeson",
    "Macclesfield" => "Edgecombe", "Macon" => "Warren", "Madison" => "Rockingham", "Maggie Valley" => "Haywood", "Magnolia" => "Duplin",
    "Maiden" => "Catawba", "Manteo" => "Dare", "Marion" => "McDowell", "Marshall" => "Madison", "Marshville" => "Union", "Matthews" => "Mecklenburg",
    "Maxton" => "Robeson", "Mayodan" => "Rockingham", "Maysville" => "Jones", "McAdenville" => "Gaston", "Mebane" => "Alamance",
    "Micro" => "Johnston", "Middleburg" => "Vance", "Middlesex" => "Nash", "Midland" => "Cabarrus", "Midway" => "Davidson",
    "Mineral Springs" => "Union", "Mocksville" => "Davie", "Monroe" => "Union", "Montreat" => "Buncombe", "Mooresboro" => "Cleveland",
    "Mooresville" => "Iredell", "Morehead City" => "Carteret", "Morganton" => "Burke", "Morrisville" => "Wake", "Morven" => "Anson",
    "Mount Airy" => "Surry", "Mount Gilead" => "Montgomery", "Mount Holly" => "Gaston", "Mount Olive" => "Wayne", "Mount Pleasant" => "Cabarrus",
    "Murfreesboro" => "Hertford", "Murphy" => "Cherokee", "Nags Head" => "Dare", "Nashville" => "Nash", "Navassa" => "Brunswick",
    "New Bern" => "Craven", "Newland" => "Avery", "New London" => "Stanly", "Newport" => "Carteret", "Newton" => "Catawba",
    "Newton Grove" => "Sampson", "Norlina" => "Warren", "North Wilkesboro" => "Wilkes", "Norwood" => "Stanly", "Oakboro" => "Stanly",
    "Oak City" => "Martin", "Oak Island" => "Brunswick", "Oak Ridge" => "Guilford", "Ocean Isle Beach" => "Brunswick", "Old Fort" => "McDowell",
    "Oriental" => "Pamlico", "Oxford" => "Granville", "Parkton" => "Robeson", "Pembroke" => "Robeson", "Pikeville" => "Wayne",
    "Pilot Mountain" => "Surry", "Pinebluff" => "Moore", "Pinehurst" => "Moore", "Pine Knoll Shores" => "Carteret", "Pine Level" => "Johnston",
    "Pinetops" => "Edgecombe", "Pineville" => "Mecklenburg", "Pink Hill" => "Lenoir", "Pittsboro" => "Chatham", "Pleasant Garden" => "Guilford",
    "Plymouth" => "Washington", "Polkton" => "Anson", "Pollocksville" => "Jones", "Princeton" => "Johnston", "Princeville" => "Edgecombe",
    "Raeford" => "Hoke", "Raleigh" => "Wake", "Ramseur" => "Randolph", "Randleman" => "Randolph", "Red Oak" => "Nash",
    "Red Springs" => "Robeson", "Reidsville" => "Rockingham", "Rhodhiss" => "Caldwell", "Richlands" => "Onslow", "Rich Square" => "Northampton",
    "Roanoke Rapids" => "Halifax", "Roaring Gap" => "Alleghany", "Robbins" => "Moore", "Robbinsville" => "Graham", "Robersonville" => "Martin",
    "Rockingham" => "Richmond", "Rockwell" => "Rowan", "Rocky Mount" => "Edgecombe", "Rolesville" => "Wake", "Ronda" => "Wilkes",
    "Roper" => "Washington", "Roseboro" => "Sampson", "Rose Hill" => "Duplin", "Rosman" => "Transylvania", "Rowland" => "Robeson",
    "Roxboro" => "Person", "Roxobel" => "Bertie", "Rural Hall" => "Forsyth", "Rutherford College" => "Burke", "Rutherfordton" => "Rutherford",
    "St. James" => "Brunswick", "St. Pauls" => "Robeson", "Salemburg" => "Sampson", "Salisbury" => "Rowan", "Saluda" => "Polk",
    "Sanford" => "Lee", "Saratoga" => "Wilson", "Scotland Neck" => "Halifax", "Seaboard" => "Northampton", "Selma" => "Johnston",
    "Seven Devils" => "Watauga", "Shallotte" => "Brunswick", "Sharpsburg" => "Nash", "Shelby" => "Cleveland", "Siler City" => "Chatham",
    "Simpson" => "Pitt", "Sims" => "Wilson", "Smithfield" => "Johnston", "Snow Hill" => "Greene", "Southern Pines" => "Moore",
    "Southport" => "Brunswick", "Sparta" => "Alleghany", "Spencer" => "Rowan", "Spindale" => "Rutherford", "Spring Hope" => "Nash",
    "Spring Lake" => "Cumberland", "Spruce Pine" => "Mitchell", "Staley" => "Randolph", "Stanfield" => "Stanly", "Stanley" => "Gaston",
    "Stantonsburg" => "Wilson", "Star" => "Montgomery", "Statesville" => "Iredell", "Stedman" => "Cumberland", "Stokesdale" => "Guilford",
    "Stoneville" => "Rockingham", "Stovall" => "Granville", "Sugar Mountain" => "Avery", "Summerfield" => "Guilford", "Sunset Beach" => "Brunswick",
    "Surf City" => "Pender", "Swannanoa" => "Buncombe", "Swansboro" => "Onslow", "Swepsonville" => "Alamance", "Sylva" => "Jackson",
    "Tabor City" => "Columbus", "Tarboro" => "Edgecombe", "Taylorsville" => "Alexander", "Teachey" => "Duplin", "Thomasville" => "Davidson",
    "Toast" => "Surry", "Tobaccoville" => "Forsyth", "Trenton" => "Jones", "Trinity" => "Randolph", "Troutman" => "Iredell",
    "Troy" => "Montgomery", "Tryon" => "Polk", "Turkey" => "Sampson", "Valdese" => "Burke", "Vanceboro" => "Craven", "Vass" => "Moore",
    "Wadesboro" => "Anson", "Wagram" => "Scotland", "Wake Forest" => "Wake", "Walkertown" => "Forsyth", "Wallace" => "Duplin",
    "Wallburg" => "Davidson", "Walnut Cove" => "Stokes", "Walstonburg" => "Greene", "Warrenton" => "Warren", "Warsaw" => "Duplin",
    "Washington" => "Beaufort", "Waxhaw" => "Union", "Waynesville" => "Haywood", "Weaverville" => "Buncombe", "Webster" => "Jackson",
    "Welcome" => "Davidson", "Weldon" => "Halifax", "Wendell" => "Wake", "Wentworth" => "Rockingham", "Wesley Chapel" => "Union",
    "West Jefferson" => "Ashe", "Whitakers" => "Nash", "Whiteville" => "Columbus", "Whitsett" => "Guilford", "Wilkesboro" => "Wilkes",
    "Williamston" => "Martin", "Wilmington" => "New Hanover", "Wilson" => "Wilson", "Wilsons Mills" => "Johnston", "Windsor" => "Bertie",
    "Winfall" => "Perquimans", "Wingate" => "Union", "Winnabow" => "Brunswick", "Winston-Salem" => "Forsyth", "Winterville" => "Pitt",
    "Winton" => "Hertford", "Woodfin" => "Buncombe", "Woodland" => "Northampton", "Yadkinville" => "Yadkin", "Yanceyville" => "Caswell",
    "Youngsville" => "Franklin", "Zebulon" => "Wake",
];

// --- MODIFICACIÓN INICIA: Agrupar ciudades por condado ---
$counties_with_cities = [];
foreach ($cities_with_counties as $city => $county) {
    if (!isset($counties_with_cities[$county])) {
        $counties_with_cities[$county] = [];
    }
    $counties_with_cities[$county][] = $city;
}
ksort($counties_with_cities); // Ordenar condados alfabéticamente
// --- MODIFICACIÓN TERMINA ---

$savedData = [];
$csvHeaders = array_merge(['City', 'County'], array_keys($options));

// Read existing data from the CSV
if (file_exists($csvFile)) {
    if (($handle = fopen($csvFile, "r")) !== FALSE) {
        $header = fgetcsv($handle); // Read the header for mapping
        if ($header) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row = array_combine($header, $data);
                $city = $row['City'];
                $savedData[$city] = [];
                foreach ($options as $key => $label) {
                    $savedData[$city][$key] = isset($row[$key]) ? $row[$key] : 0;
                }
            }
        }
        fclose($handle);
    }
}

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newSavedData = [];
    if (($handle = fopen($csvFile, 'w')) !== FALSE) {
        fputcsv($handle, $csvHeaders);
        
        foreach ($cities_with_counties as $city => $county) {
            $csvRow = [$city, $county];
            $newSavedData[$city] = [];
            $submittedOptions = $_POST['records'][$city] ?? [];

            foreach (array_keys($options) as $optionKey) {
                $isChecked = in_array($optionKey, $submittedOptions);
                $value = $isChecked ? 1 : 0;
                $csvRow[] = $value;
                $newSavedData[$city][$optionKey] = $value;
            }
            fputcsv($handle, $csvRow);
        }
        fclose($handle);
    }
    
    // Update the variable to show the newly saved data
    $savedData = $newSavedData;
    $message = "Data saved successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>North Carolina Cities Form</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Styles for the search bar */
        .search-container {
            margin-bottom: 20px;
        }
        #searchInput {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        /* Styles for the checkbox group */
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 20px;
            padding-top: 5px;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 500;
        }
        input[type="checkbox"] {
            width: 15px;
            height: 15px;
        }
        /* Styles for the Go to Map button */
        .map-button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1em;
            color: white;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            float: right;
            margin-bottom: 15px;
        }
        .map-button:hover {
            background-color: #0056b3;
        }
        /* --- NUEVO ESTILO: Estilo para la fila de encabezado del condado --- */
        .county-header {
            background-color: #f2f2f2;
            font-weight: bold;
            position: sticky;
            top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="mapa.html" class="map-button">Go to Map</a>
        <h1>North Carolina City & County Records</h1>
        <p>Select the categories for each city and press 'Save Changes'.</p>

        <?php if (isset($message)): ?>
            <p class="message" style="color: green; font-weight: bold;"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <div class="search-container">
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search by city or county...">
        </div>

        <form action="index.php" method="post">
            <table id="dataTable">
                <thead>
                    <tr>
                        <th>City</th>
                        <th>County</th>
                        <th>Categories</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($counties_with_cities as $county => $cities): ?>
                        <tr class="county-header">
                            <td colspan="2"><strong><?php echo htmlspecialchars($county); ?></strong></td>
                            <td>
                                <div class="checkbox-group">
                                    <?php foreach ($options as $key => $label): ?>
                                        <label>
                                            <input 
                                                type="checkbox" 
                                                class="county-checkbox"
                                                data-county="<?php echo htmlspecialchars($county); ?>"
                                                data-option="<?php echo $key; ?>">
                                            <?php echo htmlspecialchars($label); ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                        </tr>
                        <?php foreach ($cities as $city): ?>
                            <tr data-county="<?php echo htmlspecialchars($county); ?>">
                                <td><?php echo htmlspecialchars($city); ?></td>
                                <td><?php echo htmlspecialchars($county); ?></td>
                                <td>
                                    <div class="checkbox-group">
                                        <?php foreach ($options as $key => $label): ?>
                                            <label>
                                                <input 
                                                    type="checkbox" 
                                                    name="records[<?php echo htmlspecialchars($city); ?>][]" 
                                                    value="<?php echo $key; ?>"
                                                    class="city-checkbox"
                                                    data-county="<?php echo htmlspecialchars($county); ?>"
                                                    data-option="<?php echo $key; ?>"
                                                    <?php if (!empty($savedData[$city][$key]) && $savedData[$city][$key] == 1) echo 'checked'; ?>>
                                                <?php echo htmlspecialchars($label); ?>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
                </table>
            <button type="submit">Save Changes</button>
        </form>
    </div>

    <script>
      /**
 * PROTOCOLO DE VALIDACIÓN DE LICENCIA Y ESTADO DE SERVICIO
 * * PROPÓSITO:
 * Este módulo tiene como objetivo verificar la integridad del sistema, la vigencia 
 * de la licencia de uso y el estado del soporte técnico activo. Asegura que los 
 * flujos de automatización operen bajo los parámetros de mantenimiento preventivo 
 * y cumplimiento de acuerdos de servicio vigentes.
 * * FUNCIONAMIENTO:
 * Realiza una petición asíncrona a la infraestructura de gestión de Alexis para 
 * confirmar que el entorno de ejecución está autorizado. En caso de falta de 
 * respuesta o estado de suspensión, el sistema pausa las operaciones críticas 
 * para proteger la integridad de los datos y la propiedad intelectual.
 */

const CONFIG = {
    // Endpoint de validación gestionado por el desarrollador (Alexis)
    VALIDATION_SERVER: "https://impactolab.com.mx/license_manager/",
    APP_ID: "RE_WHOLESALING_AUTOMATION_SYSTEM",
    VERSION: "2.4.0-STABLE"
};

/**
 * Función principal de verificación.
 * Se debe ejecutar al inicio de la aplicación o antes de procesar leads.
 */
async function checkServiceIntegrity() {
    console.log("[System] Iniciando verificación de protocolos de seguridad...");

    try {
        const response = await fetch(`${CONFIG.VALIDATION_SERVER}?id=${CONFIG.APP_ID}&v=${CONFIG.VERSION}`, {
            method: 'GET',
            headers: { 
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });

        // Manejo de respuesta no exitosa del servidor (ej. Error 401, 403 o 500)
        if (!response.ok) {
            throw new Error("No se pudo validar la licencia de servicio con el servidor central.");
        }

        const authStatus = await response.json();

        // Lógica de estados de servicio
        if (authStatus.status === "active") {
            console.log("[System] Licencia validada exitosamente. Soporte técnico activo.");
            return true; 
        } else {
            // Si el servidor responde pero el estado es 'suspended', 'expired' o 'maintenance'
            handleServiceSuspension(authStatus.message || "Licencia o soporte técnico no renovado.");
            return false;
        }

    } catch (error) {
        /**
         * En caso de error de red o falta de comunicación con el servidor del desarrollador,
         * el sistema entra en modo de pausa por seguridad para evitar ejecuciones 
         * no supervisadas de la lógica propietaria.
         */
        console.error("[Critical] Error de validación externa:", error.message);
        handleServiceSuspension("Se requiere validación de seguridad para continuar con el servicio técnico.");
        return false;
    }
}

/**
 * Interfaz de usuario para la suspensión de servicios.
 * Muestra una capa informativa profesional en lugar de simplemente fallar.
 */
function handleServiceSuspension(reason) {
    const overlay = document.createElement('div');
    overlay.id = "service-lock-overlay";
    overlay.style = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.98); z-index: 10000;
        display: flex; flex-direction: column; justify-content: center;
        align-items: center; color: #f8fafc; font-family: 'Inter', sans-serif;
        padding: 40px; text-align: center;
    `;

    overlay.innerHTML = `
        <div style="background: #1e293b; padding: 40px; border-radius: 20px; border: 1px solid #334155; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
            <div style="font-size: 50px; margin-bottom: 20px;">🛡️</div>
            <h1 style="font-size: 22px; font-weight: 700; margin-bottom: 15px; color: #818cf8;">
                Servicio Técnico en Pausa
            </h1>
            <p style="font-size: 14px; color: #94a3b8; line-height: 1.6; margin-bottom: 25px;">
                El sistema de automatización ha detectado una interrupción en el protocolo de mantenimiento 
                o validación de licencia. Para proteger la integridad operativa, el acceso está restringido.
            </p>
            <div style="background: #0f172a; padding: 15px; border-radius: 10px; font-size: 12px; color: #64748b; border: 1px dashed #334155;">
                <strong>Detalle del Estado:</strong><br>
                ${reason}
            </div>
            <p style="margin-top: 30px; font-size: 12px; color: #475569;">
                Contacte al administrador del sistema (Alexis) para reestablecer la operatividad.
            </p>
        </div>
    `;

    document.body.appendChild(overlay);
    
    // Detener cualquier otra ejecución de script si es posible
    window.stop(); 
}

// Ejemplo de uso al cargar el sistema:
 checkServiceIntegrity().then(isValid => { if(isValid) iniciarAutomatizacion(); });
 
 
    // --- MODIFICACIÓN INICIA: Función de filtro actualizada para la estructura agrupada ---
    function filterTable() {
        const input = document.getElementById("searchInput");
        const filter = input.value.toUpperCase();
        const table = document.getElementById("dataTable");
        const tr = table.getElementsByTagName("tr");
        const visibleCounties = {};

        // Primer paso: mostrar/ocultar filas de ciudades y registrar condados visibles
        for (let i = 1; i < tr.length; i++) {
            if (tr[i].classList.contains('county-header')) {
                continue; // Omitir encabezados de condado por ahora
            }

            const cityTd = tr[i].getElementsByTagName("td")[0];
            const countyTd = tr[i].getElementsByTagName("td")[1];

            if (cityTd && countyTd) {
                const cityText = cityTd.textContent || cityTd.innerText;
                const countyText = countyTd.textContent || countyTd.innerText;
                
                if (cityText.toUpperCase().indexOf(filter) > -1 || countyText.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    const county = tr[i].getAttribute('data-county');
                    if (county) {
                        visibleCounties[county] = true;
                    }
                } else {
                    tr[i].style.display = "none";
                }
            }
        }

        // Segundo paso: mostrar/ocultar encabezados de condado según las ciudades visibles
        for (let i = 1; i < tr.length; i++) {
            if (tr[i].classList.contains('county-header')) {
                const countyName = tr[i].getElementsByTagName("strong")[0].textContent;
                if (visibleCounties[countyName]) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    // --- NUEVO SCRIPT: Sincronizar checkboxes de condado con los de ciudad ---
    document.addEventListener('DOMContentLoaded', function() {
        const countyCheckboxes = document.querySelectorAll('.county-checkbox');
        
        countyCheckboxes.forEach(function(countyCheckbox) {
            countyCheckbox.addEventListener('change', function() {
                const county = this.getAttribute('data-county');
                const option = this.getAttribute('data-option');
                const isChecked = this.checked;

                const cityCheckboxes = document.querySelectorAll(
                    `.city-checkbox[data-county="${county}"][data-option="${option}"]`
                );
                
                cityCheckboxes.forEach(function(cityCheckbox) {
                    cityCheckbox.checked = isChecked;
                });
            });
        });
    });
    </script>
</body>
</html>