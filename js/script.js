// Fade-in des sections au scroll
const faders = document.querySelectorAll('.fade');

function handleScroll() {
    const trigger = window.innerHeight - 120;

    faders.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < trigger) {
            el.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', handleScroll);
window.addEventListener('load', handleScroll);

// Formulaire de commande : WhatsApp + Email
const orderForm = document.getElementById('orderForm');
const btnWhats = document.getElementById('sendWhatsApp');
const btnEmail = document.getElementById('sendEmail');

function getOrderData() {
    const name = document.getElementById('clientName').value.trim();
    const phone = document.getElementById('clientPhone').value.trim();
    const details = document.getElementById('orderDetails').value.trim();
    return { name, phone, details };
}

function validateOrder({ name, phone, details }) {
    return name !== "" && phone !== "" && details !== "";
}

btnWhats.addEventListener('click', () => {
    const data = getOrderData();

    if (!validateOrder(data)) {
        alert("Merci de remplir tous les champs de commande.");
        return;
    }

    const numero = "22879963708"; // Ton numéro
    const message = 
`Bonjour Burger Lomé,
Je suis ${data.name}.
Numéro WhatsApp : ${data.phone}

Je souhaite commander :
${data.details}

Merci de me confirmer la commande.`;

    const url = `https://wa.me/${numero}?text=${encodeURIComponent(message)}`;
    window.open(url, '_blank');
    orderForm.reset();
});

btnEmail.addEventListener('click', () => {
    const data = getOrderData();

    if (!validateOrder(data)) {
        alert("Merci de remplir tous les champs de commande.");
        return;
    }

    const email = "djaglijosephbenoit@gmail.com"; // Ton email
    const subject = "Nouvelle commande - Burger Lomé";
    const body = 
`Nouvelle commande Burger Lomé

Nom : ${data.name}
Numéro WhatsApp : ${data.phone}

Détails de la commande :
${data.details}

Merci.`;

    window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    orderForm.reset();
});
