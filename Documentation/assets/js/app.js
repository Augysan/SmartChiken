/* ==========================================
   SMARTCHICKEN
   Composants pédagogiques
========================================== */

// Affiche ou masque un bloc de contenu.
function initialiserAccordeons() {
  const boutons = document.querySelectorAll("[data-accordion]");

  boutons.forEach((bouton) => {
    bouton.addEventListener("click", () => {
      const contenu = bouton.nextElementSibling;
      const ouvert = bouton.getAttribute("aria-expanded") === "true";

      bouton.setAttribute("aria-expanded", String(!ouvert));

      if (contenu) {
        contenu.hidden = ouvert;
      }
    });
  });
}

// Affiche un message de confirmation lorsqu'un code est copié.
async function copierCode(bouton) {
  const bloc = bouton.closest(".code-container");
  const code = bloc?.querySelector("pre code");

  if (!code) return;

  try {
    await navigator.clipboard.writeText(code.innerText);

    const ancienTexte = bouton.textContent;
    bouton.textContent = "Copié !";

    setTimeout(() => {
      bouton.textContent = ancienTexte;
    }, 1500);
  } catch (erreur) {
    bouton.textContent = "Copie impossible";
  }
}

// Initialise les boutons de copie.
function initialiserCopieCode() {
  document.querySelectorAll("[data-copy-code]").forEach((bouton) => {
    bouton.addEventListener("click", () => copierCode(bouton));
  });
}

// Point d'entrée.
document.addEventListener("DOMContentLoaded", () => {
  initialiserAccordeons();
  initialiserCopieCode();
  initialiserQuiz();
});

function initialiserQuiz() {
  const bouton = document.querySelector("#corriger-quiz");
  const resultat = document.querySelector("#quiz-resultat");
  const correction = document.querySelector("#quiz-correction");

  if (!bouton || !resultat || !correction) return;

  const reponses = {
    q1: "b",
    q2: "c",
    q3: "a",
    q4: "b",
    q5: "a",
    q6: "b",
    q7: "a",
    q8: "b",
  };

  bouton.addEventListener("click", () => {
    let score = 0;
    let nombreRepondu = 0;

    Object.entries(reponses).forEach(([question, bonneReponse]) => {
      const choix = document.querySelector(`input[name="${question}"]:checked`);

      if (choix) {
        nombreRepondu++;

        if (choix.value === bonneReponse) {
          score++;
        }
      }
    });

    resultat.hidden = false;
    correction.hidden = false;

    resultat.textContent =
      `Résultat : ${score}/8. ` + `${nombreRepondu}/8 questions répondues.`;

    correction.innerHTML = `
            <h4>Correction du quiz</h4>
            <ol>
                <li>1. b : une Resource structure les données renvoyées par l'API.</li>
                <li>2. c : le hachage évite de stocker les mots de passe en clair.</li>
                <li>3. a : make() construit en mémoire, create() enregistre.</li>
                <li>4. b : une transaction garantit un ensemble d'opérations cohérent.</li>
                <li>5. a : with() permet le chargement anticipé des relations.</li>
                <li>6. b : lockForUpdate() verrouille les lignes concernées.</li>
                <li>7. a : l'insertion par lots réduit certaines opérations individuelles.</li>
                <li>8. b : RPS signifie requêtes traitées par seconde.</li>
            </ol>
        `;
  });
}
