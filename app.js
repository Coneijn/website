window.onload = function () {

  $('.clear_button1').click(function(){ clear1(); }); 
  $('.calculate_button1').click(function(){ calculate1(); }); 
  $('.clear_button2').click(function(){ clear2(); }); 
  $('.calculate_button2').click(function(){ calculate2(); }); 

  //open tab events
  document.querySelectorAll(".tablink").forEach(button => {
      button.addEventListener("click", function(event) {
          open_tab(event, this.getAttribute("data-tab"));
      });
  });
  //On select formula change listener
  document.getElementById('cal2_select').addEventListener('change', show_selected_group);
  show_selected_group();


  const isTWA = navigator.userAgent.includes("Chrome") && window.matchMedia('(display-mode: standalone)').matches;
  //if (!isTWA) { document.body.innerHTML = "<h3>Access Denied</h3>"; }

}//End onload


function open_tab(evt, tabcName) {
  var i, x, tablinks;
  x = document.getElementsByClassName("tabc");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablink");
  for (i = 0; i < x.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" w3-blue", "");
  }
  document.getElementById(tabcName).style.display = "block";
  evt.currentTarget.className += " w3-blue";
}



function show_selected_group(){
  //alert( document.getElementById('cal2_select').value );
  let selected_option = document.getElementById('cal2_select').value;

  document.getElementById('NOI1').value = "";
  document.getElementById('FMV1').value = "";
  document.getElementById('CapRate2').value = "";
  document.getElementById('FMV2').value = "";
  document.getElementById('NOI3').value = "";
  document.getElementById('CapRate3').value = "";

  hideElementsByClass('cal2_g1');
  hideElementsByClass('cal2_g2');
  hideElementsByClass('cal2_g3');
  showElementsByClass(selected_option);
}

function hideElementsByClass(className) {
    let elements = document.querySelectorAll(`.${className}`);
    elements.forEach(element => {
        element.style.display = 'none';
    });
}

function showElementsByClass(className) {
    let elements = document.querySelectorAll(`.${className}`);
    elements.forEach(element => {
        element.style.display = 'grid';
    });
}

// Function to format numbers as USD currency
function formatAsUSD(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0 //Round to 0 fraction digits
    }).format(amount);
}


function clear1() { //alert("Clear");
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
            input.value = ''; // Clear the value
    });
    document.getElementById("outputDashboard").innerHTML = "";
}

function clear2() { //alert("Clear");
    const inputs = document.querySelectorAll('#calculatorForm2 input');
    inputs.forEach(input => {
            input.value = ''; // Clear the value
    });
    document.getElementById("outputDashboard2").innerHTML = "";
}


function calculate2() {
    // Input Fields
    const NOI1 = parseFloat(document.getElementById("NOI1").value.replace(/[^0-9.-]+/g, "")) || 0;
    const FMV1 = parseFloat(document.getElementById("FMV1").value.replace(/[^0-9.-]+/g, "")) || 0;

    const FMV2 = parseFloat(document.getElementById("FMV2").value.replace(/[^0-9.-]+/g, "")) || 0;
    const CapRate2 = parseFloat(document.getElementById("CapRate2").value) / 100 || 0;
    
    const NOI3 = parseFloat(document.getElementById("NOI3").value.replace(/[^0-9.-]+/g, "")) || 0;
    const CapRate3 = parseFloat(document.getElementById("CapRate3").value) / 100 || 0;

    let output_table = "";

    let selected_option = document.getElementById('cal2_select').value;

    if(selected_option=="cal2_g1"){//if(NOI1 && FMV1){

      const CapRate1 = FMV1 === 0 ? 0 : NOI1 / FMV1; 
      output_table = `
        <table class="output_table" style="width:80%;">
          <tr><td><h3>Results</h3></td><td></td></tr>
          <tr><td class="key">Cap Rate (%)</td><td class="value">`+ (CapRate1 * 100).toFixed(2) +`%</td><td class="value"></td></tr>
        </table>`;

    }else if(selected_option=="cal2_g2"){ //if(FMV2 && CapRate2){

      const NOI2 = CapRate2 * FMV2; 
      output_table = `
        <table class="output_table" style="width:80%;">
          <tr><td><h3>Results</h3></td><td></td></tr>
          <tr><td class="key">NOI</td><td class="value">`+formatAsUSD(NOI2)+`</td><td class="value"></td></tr>
        </table>`;

    }else if(selected_option=="cal2_g3"){//if(NOI3 && CapRate3){

      const FMV3 = CapRate3 === 0 ? 0 : NOI3 / CapRate3; 
      output_table = `
        <table class="output_table" style="width:80%;">
          <tr><td><h3>Results</h3></td><td></td></tr>
          <tr><td class="key">FMV</td><td class="value">`+ formatAsUSD(FMV3)+`</td><td class="value"></td></tr>
        </table>`;

    }

    document.getElementById("outputDashboard2").innerHTML = ""; // Clear existing
    document.getElementById("outputDashboard2").innerHTML = output_table;//
}


function calculate1() {
    // Input Fields
    const askingPrice = parseFloat(document.getElementById("askingPrice").value.replace(/[^0-9.-]+/g, "")) || 0;
    const units = parseFloat(document.getElementById("units").value) || 0;
    const downPaymentPercent = parseFloat(document.getElementById("downPayment").value) / 100 || 0;
    const interestOnlyMonths = parseFloat(document.getElementById("interestOnly").value) || 0;
    const grossPotentialRent = parseFloat(document.getElementById("grossPotentialRent").value.replace(/[^0-9.-]+/g, "")) || 0;
    const vacancy = -1*parseFloat(document.getElementById("vacancy").value.replace(/[^0-9.-]+/g, "")) || 0; //Convert positive to negative
    const concessions = -1*parseFloat(document.getElementById("concessions").value.replace(/[^0-9.-]+/g, "")) || 0;
    const otherIncome = parseFloat(document.getElementById("otherIncome").value.replace(/[^0-9.-]+/g, "")) || 0;
    const totalExpensesOverride = parseFloat(document.getElementById("totalExpenses").value.replace(/[^0-9.-]+/g, "")) || 0;
    const interestRate = parseFloat(document.getElementById("interestRate").value) / 100 || 0;
    const amortizationYears = parseFloat(document.getElementById("amortizationYears").value) || 0;
    const marketCapRate = parseFloat(document.getElementById("marketCapRate").value) / 100 || 0;
    const repairs = parseFloat(document.getElementById("repairs").value.replace(/[^0-9.-]+/g, "")) || 0; //25000 * units; // 25000*B4
    const operatingReserves = parseFloat(document.getElementById("operatingReserves").value.replace(/[^0-9.-]+/g, "")) || 0; //1000 * units; // B4*1000

    // Calculations based on formulas
    const purchase = askingPrice; // B2
    const pricePerUnit = units === 0 ? 0 : askingPrice / units; // B3/B4
    const downPayment = askingPrice * downPaymentPercent; // B6*B3
    const loanBalance = askingPrice - downPayment; // B3-B7
    const estimatedClosingCost = askingPrice*0.02;
    const totalAcquisitionCost = repairs + askingPrice + operatingReserves + estimatedClosingCost; // B10+B3+B11
    const averageMonthlyRent = grossPotentialRent === 0 ? 0 : grossPotentialRent / 12 / units; // IF(B14=0,0,B14/12/B4)
    const vacancyPercent = grossPotentialRent === 0 ? 0 : -vacancy / grossPotentialRent; // IFERROR(-B15/B14,0)
    const concessionsPercent = grossPotentialRent === 0 ? 0 : -concessions / grossPotentialRent; // IFERROR(-B17/B14,0)
    const grossPotentialIncome = grossPotentialRent + vacancy + concessions; // B14+B15+B17
    const effectiveGrossIncome = grossPotentialIncome + otherIncome; // B19+B20
    const totalExpenses = totalExpensesOverride; // Manual override
    const totalExpensesPercent = effectiveGrossIncome === 0 ? 0 : totalExpenses / effectiveGrossIncome; // Manual override
    const netOperatingIncome = effectiveGrossIncome - totalExpenses; // NOI
    const capRate = askingPrice === 0 ? 0 : netOperatingIncome / askingPrice; // NOI / Sales Price

    //console.log(interestOnlyMonths); interestOnlyMonths > 0 ? console.log("Over 0") : console.log("Is 0");
    const debtService = interestOnlyMonths > 0 ? interestRate*loanBalance : calculatePMT(interestRate, amortizationYears, loanBalance);
    //loanBalance * (interestRate / (1 - Math.pow(1 + interestRate, -amortizationYears * 12))); // Debt Service
    const cashflowafter_debtService = netOperatingIncome - debtService; //NOI - Debt service
    const debtCoverageRatio = debtService === 0 ? 0 : netOperatingIncome / debtService; // NOI / Debt Service
    const fairMarketValue = marketCapRate === 0 ? 0 : netOperatingIncome / marketCapRate; // NOI / Market Cap Rate

    // Display Outputs as Dashboard Cards
    const outputDashboard = document.getElementById("outputDashboard"); 
    outputDashboard.innerHTML = ""; // Clear existing cards

    let output_table = ``;

    output_table = `
    <table class="output_table">
        <tr><td><h3>Acquisition</h3></td><td></td></tr>
        <tr><td class="key">Purchase</td><td class="value">`+formatAsUSD(purchase)+`</td><td class="value"></td></tr>
        <tr><td class="key">Price Per Unit</td><td class="value">`+ formatAsUSD(pricePerUnit)+`</td><td class="value"></td></tr>
        <tr><td class="key">Down Payment ($)</td><td class="value">`+ formatAsUSD(downPayment)+`</td><td class="value"></td></tr>
        <tr><td class="key">Loan Balance</td><td class="value">`+ formatAsUSD(loanBalance)+`</td><td class="value"></td></tr>
        <tr><td class="key">Estimated Closing Cost (2%)</td><td class="value">`+ formatAsUSD(estimatedClosingCost)+`</td><td class="value"></td></tr>
        <tr><td class="key">Total Acquisition Cost</td><td class="value">`+ formatAsUSD(totalAcquisitionCost)+`</td><td class="value"></td></tr>
        <tr><td><h3>Income</h3></td><td></td></tr>
        <tr><td class="key">Average Monthly Rent</td><td class="value">`+ formatAsUSD(averageMonthlyRent)+`</td><td class="value"></td></tr>
        <tr><td class="key">Gross Potential Rent</td><td class="value">`+ formatAsUSD(grossPotentialRent)+`</td><td class="value"></td></tr>
        <tr><td class="key">Vacancy</td><td class="value color_red">`+formatAsUSD(vacancy)+`</td><td class="value color_red">`+(vacancyPercent * 100).toFixed(2)+`%</td></tr>
        <tr><td class="key">Concessions</td><td class="value color_red">`+formatAsUSD(concessions)+`</td><td class="value color_red">`+(concessionsPercent * 100).toFixed(2)+`%</td></tr>
        <tr><td class="key">Gross Potential Income</td><td class="value">`+ formatAsUSD(grossPotentialIncome)+`</td><td class="value"></td></tr>
        <tr><td class="key">Other Income</td><td class="value">`+ formatAsUSD(otherIncome)+`</td><td class="value"></td></tr>
        <tr><td class="key">Effective Gross Income</td><td class="value">`+ formatAsUSD(effectiveGrossIncome)+`</td><td class="value"></td></tr>
    `;

    if(totalExpensesPercent*100<=44.99){
        output_table += `<tr><td class="key">Total Expenses</td><td class="value">`+formatAsUSD(totalExpenses)+`</td><td class="value color_green">`+(totalExpensesPercent * 100).toFixed(2)+`%</td></tr>`;
    }
    else if(totalExpensesPercent*100>=45 && totalExpensesPercent*100<54.99){
        output_table += `<tr><td class="key">Total Expenses</td><td class="value">`+formatAsUSD(totalExpenses)+`</td><td class="value color_black">`+(totalExpensesPercent * 100).toFixed(2)+`%</td></tr>`;
    }
    else if(totalExpensesPercent*100>=55){
        output_table += `<tr><td class="key">Total Expenses</td><td class="value">`+formatAsUSD(totalExpenses)+`</td><td class="value color_red">`+(totalExpensesPercent * 100).toFixed(2)+`%</td></tr>`;
    }

    output_table += `
        <tr><td class="key">Net Operating Income (NOI)</td><td class="value">`+ formatAsUSD(netOperatingIncome)+`</td><td class="value"></td></tr>
        <tr><td><h3>Summary</h3></td><td></td></tr>
        <tr><td class="key">Debt Service</td><td class="value">`+ formatAsUSD(debtService)+`</td><td class="value"></td></tr>
        <tr><td class="key">Cash Flow after Debt</td><td class="value">`+ formatAsUSD(cashflowafter_debtService)+`</td><td class="value"></td></tr> 
        <tr><td class="key">Cap Rate (%)</td><td class="value">`+ (capRate * 100).toFixed(2) +`%</td><td class="value"></td></tr>
        <tr><td class="key">Debt Coverage Ratio</td><td class="value">`+ debtCoverageRatio.toFixed(2)+`</td><td class="value"></td></tr>
        <tr><td><h3>Market Cap Rate And Value</h3></td><td></td></tr>
        <tr><td class="key">Fair Market Value</td><td class="value">`+ formatAsUSD(fairMarketValue)+`</td><td class="value"></td></tr>
    </table>
    `;
    outputDashboard.innerHTML = output_table;//
}

function calculatePMT(annualRate, years, loanAmount) {
    const monthlyRate = annualRate / 12; // Convert annual rate to monthly
    const totalPayments = years * 12; // Total number of monthly payments

    // PMT formula
    const payment = (loanAmount * monthlyRate) / (1 - Math.pow(1 + monthlyRate, -totalPayments));

    // Multiply by 12 for annualized payment
    const annualPayment = payment * 12;

    return annualPayment;
}


/////////////////////////////////////////////////////////////
var currencyInputs = document.querySelectorAll('input[type="currency"]');
var percentageInputs = document.querySelectorAll('input[type="percentage"]');
var currency = 'USD' // https://www.currency-iso.org/dam/downloads/lists/list_one.xml

 // format inital value
//onBlur({target:currencyInput})
currencyInputs.forEach(input => onBlur({ target: input }));
percentageInputs.forEach(input => onBlur2({ target: input }));

// bind event listeners
currencyInputs.forEach(input => {
    input.addEventListener('focus', onFocus)
    input.addEventListener('blur', onBlur)
});
percentageInputs.forEach(input => {
  input.addEventListener('focus', onFocus2);
  input.addEventListener('blur', onBlur2);
});

// since a numeral is represented differently across the world, this has to be taken into account when parsing the string back to a number:
function currencyStringToNumber(currencyString) {
  // Get the user's locale
  const userLocale = navigator.language || navigator.userLanguage || 'en-US';

  // Remove any currency symbols and whitespace
  const cleanedString = currencyString.trim().replace(/^[^\d-]+/, '').replace(/[^\d.,\-]+$/, '');

  // Create a NumberFormat instance for parsing
  const numberFormat = new Intl.NumberFormat(userLocale);

  // Get the formatting options to determine decimal and group separators
  const formatParts = numberFormat.formatToParts(1234.5);
  const decimalSeparator = formatParts.find(part => part.type === 'decimal')?.value || '.';
  const groupSeparator = formatParts.find(part => part.type === 'group')?.value || ',';

  // Replace group separators and normalize decimal separator
  const normalizedString = cleanedString
    .replace(new RegExp(`\\${groupSeparator}`, 'g'), '')
    .replace(decimalSeparator, '.');

  // Parse the string to a number
  const number = parseFloat(normalizedString);

  // Check if the result is a valid number
  if (isNaN(number)) {
    throw new Error('Invalid number format');
  }

  return number;
};

function onFocus(e){
  var value = e.target.value;
  console.log(String(value))
  e.target.value = value ? currencyStringToNumber(value) : ''
}

function onBlur(e){
  var value = e.target.value

  var options = {
      maximumFractionDigits : 0,
      currency              : currency,
      style                 : "currency",
      currencyDisplay       : "symbol"
  }
  
  e.target.value = (value || value === 0) 
    ? currencyStringToNumber(value).toLocaleString(undefined, options)
    : ''
}

function onFocus2(e){//For percentage inputs
  var value = e.target.value;
  console.log(String(value))
  e.target.value = value ? currencyStringToNumber(value) : ''
}

function onBlur2(e){//For percentage inputs
  var value = e.target.value

  var options = {
      maximumFractionDigits : 0,
      currency              : currency,
      style                 : "currency",
      currencyDisplay       : "symbol"
  }
  
  e.target.value = (value || value === 0) 
    ? value+"%"
    : ''
}//

/////////////////////////////////////////////////////////////