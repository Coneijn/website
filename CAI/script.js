/* --- Variables y Estilos Globales --- */
:root {
    --azul-principal: #0078AE;
    --azul-marino: #00598C;
    --naranja: #F27F21;
    --verde: #65B995;
    --blanco: #FFFFFF;
    --gris-claro: #f8f9fa;
    --texto-oscuro: #343a40;
    --font-heading: 'Montserrat', sans-serif;
    --font-body: 'Lato', sans-serif;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: var(--font-body);
    color: var(--texto-oscuro);
    line-height: 1.7;
    background-color: var(--blanco);
}

.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

h1, h2, h3 {
    font-family: var(--font-heading);
    color: var(--azul-marino);
    margin-bottom: 20px;
}

h1 { font-size: 3rem; line-height: 1.2; }
h2 { font-size: 2.5rem; text-align: center; margin-bottom: 60px; }
h3 { font-size: 1.5rem; }

section {
    padding: 80px 0;
}

/* --- Botones --- */
.btn {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
    text-align: center;
}

.btn-primary {
    background-color: var(--naranja);
    color: var(--blanco);
}

.btn-primary:hover {
    background-color: #d86f18;
    transform: translateY(-2px);
}

.btn-secondary {
    background-color: var(--azul-marino);
    color: var(--blanco);
}
.btn-secondary:hover {
    background-color: var(--azul-principal);
    transform: translateY(-2px);
}

/* --- Header y Navegación --- */
.main-header {
    background: var(--blanco);
    padding: 15px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.main-header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo img {
    height: 50px;
}

.main-nav ul {
    list-style: none;
    display: flex;
    gap: 30px;
}

.main-nav a {
    text-decoration: none;
    color: var(--azul-marino);
    font-weight: bold;
    position: relative;
    padding-bottom: 5px;
}

.main-nav a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background-color: var(--naranja);
    transition: width 0.3s ease;
}

.main-nav a:hover::after {
    width: 100%;
}

/* --- Sección Hero --- */
.hero-section {
    background: linear-gradient(rgba(0, 90, 140, 0.7), rgba(0, 90, 140, 0.7)), url('https://images.unsplash.com/photo-1516542289912-6e1b30531557?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3wzOTAwNXwwfDF8c2VhcmNofDI3fHxjb21mb3J0aW5nJTIwcm9vbXxlbnwwfHx8fDE3MjQ2OTE0MTd8MA&ixlib=rb-4.0.3&q=80&w=1080') no-repeat center center/cover;
    color: var(--blanco);
    text-align: center;
    padding: 120px 0;
}

.hero-section h1 {
    color: var(--blanco);
}

.hero-section p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto 30px;
}

/* --- Sección Visión --- */
.vision-section {
    background-color: var(--gris-claro);
    text-align: center;
}

.vision-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 40px;
    text-align: left;
}

.vision-text h3 {
    border-left: 4px solid var(--naranja);
    padding-left: 15px;
    margin-bottom: 15px;
}

/* --- Sección Proceso --- */
.process-steps {
    display: flex;
    justify-content: space-between;
    text-align: center;
    gap: 40px;
}

.step {
    flex: 1;
}

.step-number {
    width: 60px;
    height: 60px;
    background-color: var(--naranja);
    color: var(--blanco);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    margin: 0 auto 20px;
    font-family: var(--font-heading);
}

/* --- Sección FAQ --- */
.faq-section { background-color: var(--gris-claro); }

.faq-accordion {
    max-width: 800px;
    margin: 0 auto;
}

.faq-accordion details {
    background: var(--blanco);
    border-radius: 5px;
    margin-bottom: 10px;
    border: 1px solid #eee;
}

.faq-accordion summary {
    padding: 20px;
    font-weight: bold;
    cursor: pointer;
    list-style: none;
    position: relative;
    font-size: 1.1rem;
    color: var(--azul-marino);
}

.faq-accordion summary::after {
    content: '+';
    position: absolute;
    right: 20px;
    font-size: 1.5rem;
    transition: transform 0.2s ease;
}

.faq-accordion details[open] summary::after {
    transform: rotate(45deg);
}

.faq-accordion p {
    padding: 0 20px 20px;
    border-top: 1px solid #eee;
    margin-top: 10px;
}


/* --- Sección Contacto --- */
.contact-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    background: var(--blanco);
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.contact-form .form-group {
    margin-bottom: 20px;
}

.contact-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.contact-form input, .contact-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-family: var(--font-body);
}

.privacy-note {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 20px;
}

.contact-info p {
    margin-bottom: 15px;
}
.contact-info a {
    color: var(--naranja);
    text-decoration: none;
}

/* --- Footer --- */
.main-footer {
    background-color: var(--azul-marino);
    color: var(--blanco);
    text-align: center;
    padding: 30px 0;
}

/* --- Media Queries (Responsividad) --- */
@media (max-width: 992px) {
    .contact-wrapper {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    h1 { font-size: 2.5rem; }
    h2 { font-size: 2rem; }

    .main-header .container {
        flex-direction: column;
        gap: 15px;
    }
    
    .main-header .btn {
        display: none; /* Ocultar el botón en el header en móviles */
    }
    
    .vision-content {
        grid-template-columns: 1fr;
    }

    .process-steps {
        flex-direction: column;
    }
}
