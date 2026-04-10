
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const steps = form.querySelectorAll('.form-step');
    const nextButtons = form.querySelectorAll('.next-step');
    const prevButtons = form.querySelectorAll('.prev-step');
    const paymentMethods = form.querySelectorAll('input[name="payment_method"]');
    
    // Handle next step buttons
    nextButtons.forEach(button => {
        button.addEventListener('click', function() {
            const currentStep = this.closest('.form-step');
            const nextStepNum = parseInt(this.dataset.next);
            const nextStep = form.querySelector(`.form-step[data-step="${nextStepNum}"]`);
            
            // Validate current step before proceeding
            if (validateStep(currentStep)) {
                currentStep.classList.remove('active');
                nextStep.classList.add('active');
                
                // Scroll to top of form
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Handle previous step buttons
    prevButtons.forEach(button => {
        button.addEventListener('click', function() {
            const currentStep = this.closest('.form-step');
            const prevStepNum = parseInt(this.dataset.prev);
            const prevStep = form.querySelector(`.form-step[data-step="${prevStepNum}"]`);
            
            currentStep.classList.remove('active');
            prevStep.classList.add('active');
            
            // Scroll to top of form
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
    
    // Handle payment method selection
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            const cardDetails = form.querySelector('.card-details');
            if (this.value === 'card') {
                cardDetails.classList.remove('hidden');
            } else {
                cardDetails.classList.add('hidden');
            }
        });
    });
    
    // Format card number input
    const cardNumber = form.querySelector('#card-number');
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            // Remove all non-digit characters
            let value = this.value.replace(/\D/g, '');
            
            // Add space after every 4 digits
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            
            this.value = value;
        });
    }
    
    // Format expiry date input
    const cardExpiry = form.querySelector('#card-expiry');
    if (cardExpiry) {
        cardExpiry.addEventListener('input', function(e) {
            // Remove all non-digit characters
            let value = this.value.replace(/\D/g, '');
            
            // Add slash after 2 digits (MM/YY)
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            
            this.value = value;
        });
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        // Final validation before submission
        const activeStep = form.querySelector('.form-step.active');
        if (!validateStep(activeStep)) {
            e.preventDefault();
        }
    });
    
    // Validate a form step
    function validateStep(step) {
        let isValid = true;
        const inputs = step.querySelectorAll('input[required], select[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
            } else {
                input.classList.remove('error');
            }
        });
        
        return isValid;
    }
});