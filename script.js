// Validation du formulaire
document.getElementById("form-contact").addEventListener("submit", function(e) {
    e.preventDefault();

    let prenom = document.getElementById("prenom").value.trim();
    let nom = document.getElementById("nom").value.trim();
    let sujet = document.getElementById("sujet").value.trim();
    let message = document.getElementById("message").value.trim();

    if(prenom === "" || nom === "" || sujet === "" || message === "") {
        alert("Veuillez remplir tous les champs.");
    } else {
        alert("Merci " + prenom + " ! Votre message a été envoyé.");
        this.reset();
    }
});
