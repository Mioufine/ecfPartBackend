import Controller from "./modules/controller.js";

 document.addEventListener('DOMContentLoaded', () => {
    try {
        console.log('DOM chargé, initialisation du controller');
        const app = new Controller();
        console.log('Controller initialisé avec succès');
    } catch (error) {
        console.error('Erreur lors de l\'initialisation:', error);
    }
});
