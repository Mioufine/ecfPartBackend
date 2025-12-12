
export default class Controller {
    constructor() {
        this.addForm();
        this.controlProgressTravel();
        this.navigationAdmin();
        this.graphComAdmin();
    }

    
    addForm() {
        
        // Sélectionner tous les boutons avec l'attribut data-toggle-form
        const toggleButtons = document.querySelectorAll('[data-toggle-form]');
        
        toggleButtons.forEach(button => {
            
            button.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Récupérer l'ID cible (sans le #)
                const targetId = button.getAttribute('data-toggle-form');
                
                // Chercher l'élément (ajouter # si nécessaire)
                const targetForm = document.querySelector('#' + targetId);
                
                if (targetForm) {
                    targetForm.classList.toggle('is-hidden');
                    
                    // Optionnel : changer le texte du bouton
                    if (targetForm.classList.contains('is-hidden')) {
                        button.textContent = 'Ajouter un véhicule';
                    } else {
                        button.textContent = 'Annuler';
                    }
                } else {
                    console.error('Formulaire non trouvé avec l\'ID:', targetId);
                }
            });
        });
    }

    controlProgressTravel(){
        document.addEventListener('click', (event) => {
            if (event.target.classList.contains('btnDepart')) {
                const article = event.target.closest('.artProgressTravel');
                if (article) {
                    const btnDepart = article.querySelector('.btnDepart');
                    const inProgress = article.querySelector('.inProgress');
                    const btnArrival = article.querySelector('.btnArrival');
                    
                    if (btnDepart) btnDepart.hidden = true;
                    if (inProgress) inProgress.hidden = false;
                    if (btnArrival) btnArrival.hidden = false;
                }
            }

        });
    }

    navigationAdmin(){
        const buttons = document.querySelectorAll('.btnNavAdmin');
        const sections = document.querySelectorAll('.admin-section');

        buttons.forEach(button => {
            button.addEventListener('click', function() {
                // Récupérer la section à afficher
                const targetSection = this.getAttribute('data-section');
                console.log(targetSection);
                
                // Masquer toutes les sections
                sections.forEach(section => {
                    section.style.display = 'none';
                    section.classList.remove('active');
                });
                
                // Retirer la classe active de tous les boutons
                buttons.forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Afficher la section ciblée
                const targetElement = document.getElementById(targetSection + 'Section');
                console.log(targetElement);
                if (targetElement) {
                    targetElement.style.display = 'block';
                    targetElement.classList.add('active');
                }
                
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');
            });
        });

        // Activer le premier bouton par défaut
        if (buttons.length > 0) {
            buttons[0].classList.add('active');
        }
    };

    
    graphComAdmin() {
        const canvas = document.getElementById('commissionsChart');
        
        if (!canvas) {
            return;
        }

        try {
            const labels = JSON.parse(canvas.getAttribute('data-labels'));
            const data = JSON.parse(canvas.getAttribute('data-values'));

            if (!labels || !data) {
                console.error('Données manquantes pour le graphique.');
                return;
            }

            const ctx = canvas.getContext('2d');
            const commissionsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Commissions par mois (€)',
                        data: data,
                        backgroundColor: 'rgba(18, 172, 31, 0.2)',
                        borderColor: 'rgba(10, 78, 25, 1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + '€';
                                }
                            }
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Erreur lors de la création du graphique:', error);
        }
    }

}

