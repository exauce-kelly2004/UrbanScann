<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form class="form-card multi-step-form" action="">
                <div class="step-indicator">
                    <span class="step-dot active"></span>
                    <span class="step-dot"></span>
                    <span class="step-dot"></span>
                </div>

                <section class="form-step active">
                    <h2>Details de la maison</h2>
                    <p class="form-subtitle">Ajoutez les informations principales de la residence.</p>

                    <label for="residence">Nom de la residence</label>
                    <div class="input-box">
                        <input type="text" id="residence" name="residence" placeholder="Ex: Residence ABC" required>
                    </div>

                    <label for="photo">Photo de la maison</label>
                    <div class="input-box">
                        <input type="file" id="photo" name="photo" required>
                    </div>

                    <label for="ville">Ville</label>
                    <div class="input-box">
                        <input type="text" id="ville" name="ville" placeholder="Ex: Paris" required>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="secondary-btn">Annuler</button>
                        <button type="button" class="primary-btn next-step">Suivant</button>
                    </div>
                </section>

                <section class="form-step">
                    <h2>Proprietaire</h2>
                    <p class="form-subtitle">Renseignez les informations du proprietaire.</p>

                    <label for="nom-complet">Nom complet</label>
                    <div class="input-box">
                        <input type="text" id="nom-complet" name="nom-complet" placeholder="Ex: John Doe" required>
                    </div>

                    <label for="profession">Fonction / profession</label>
                    <div class="input-box">
                        <input type="text" id="profession" name="profession" placeholder="Ex: Ingenieur" required>
                    </div>

                    <label for="fortune">Fortune estimee (FCFA)</label>
                    <div class="input-box">
                        <input type="number" id="fortune" name="fortune" placeholder="Ex: 1000000" required>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="secondary-btn prev-step">Retour</button>
                        <button type="button" class="primary-btn next-step">Suivant</button>
                    </div>
                </section>

                <section class="form-step">
                    <h2>Architecture</h2>
                    <p class="form-subtitle">Finalisez le style et validez l'enregistrement.</p>

                    <label for="style-architectural">Style architectural</label>
                    <div class="input-box">
                        <select name="style-architectural" id="style-architectural" class="select" required>
                            <option value="">Selectionnez un style</option>
                            <option value="moderne">Moderne</option>
                            <option value="classique">Classique</option>
                            <option value="contemporain">Contemporain</option>
                        </select>
                    </div>

                    <label for="nombre-etages">Nombre d'etages</label>
                    <div class="input-box">
                        <input type="number" id="nombre-etages" name="nombre-etages" placeholder="Ex: 15" required>
                    </div>

                    <span class="form-note">Tout est pret pour l'enregistrement.</span>

                    <div class="form-actions">
                        <button type="button" class="secondary-btn prev-step">Retour</button>
                        <button type="submit" class="primary-btn">Enregistrer</button>
                    </div>
                </section>
            </form>
        </div>
    </div>

    <script>
        const steps = Array.from(document.querySelectorAll('.form-step'));
        const dots = Array.from(document.querySelectorAll('.step-dot'));
        const nextButtons = document.querySelectorAll('.next-step');
        const prevButtons = document.querySelectorAll('.prev-step');
        let currentStep = 0;

        function updateSteps(stepIndex) {
            steps.forEach((step, index) => {
                step.classList.toggle('active', index === stepIndex);
            });

            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === stepIndex);
                dot.classList.toggle('completed', index < stepIndex);
            });
        }

        function validateStep(stepIndex) {
            const inputs = steps[stepIndex].querySelectorAll('input, select');

            for (const input of inputs) {
                if (!input.checkValidity()) {
                    input.reportValidity();
                    return false;
                }
            }

            return true;
        }

        nextButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (!validateStep(currentStep)) {
                    return;
                }

                if (currentStep < steps.length - 1) {
                    currentStep += 1;
                    updateSteps(currentStep);
                }
            });
        });

        prevButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (currentStep > 0) {
                    currentStep -= 1;
                    updateSteps(currentStep);
                }
            });
        });

        updateSteps(currentStep);
    </script>
</body>
</html>
