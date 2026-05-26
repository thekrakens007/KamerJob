// Au chargement de la page
$(document).ready(function() {


    // Sélectionner les éléments du DOM
    let categorie = document.getElementById("categorie");
    let sous_categorie = document.getElementById("sous_categorie");
    let competences = document.getElementById("competences");

    // Sélectionner la première option de l'élément categorie
    // Déclencher l'événement change sur l'élément categorie

    // Ajouter un écouteur d'événement sur le changement de catégorie
    $(document).on("change", "#categorie", function() {      // Récupérer l'id de la catégorie sélectionnée
      let categorie_id = $(this).find(":selected").data("id");
      // Faire une requête Ajax vers le contrôleur pour obtenir les sous-catégories et les compétences
      $.ajax({
        url: "/sous_categories/" + categorie_id,
        type: "GET",
        dataType: "json",
        success: function(data) {
          // Vider les éléments sous_categorie et competences
          sous_categorie.innerHTML = "";
          competences.innerHTML = "";
          // Parcourir les données reçues
          data.forEach(function(sous_cat) {

            // Créer une option pour chaque sous-catégorie
            let option = document.createElement("option");
            option.setAttribute("data-id",sous_cat.id);
            option.value=sous_cat.id;
            option.textContent = sous_cat.nom;
            // Ajouter l'option à l'élément sous_categorie
            sous_categorie.append(option);
            // Si c'est la première sous-catégorie, afficher ses compétences
          });
          competences.innerHTML = "";
          console.log(data[0]);
          // Afficher les compétences reçues
          afficherCompetences(data[0].competences);
        },
        error: function(error) {
          console.log(error);
        }
      });
    });

    // Ajouter un écouteur d'événement sur le changement de sous-catégorie
    sous_categorie.addEventListener("change", function() {
      // Récupérer l'id de la sous-catégorie sélectionnée
      let sous_categorie_id = $(this).find(":selected").data("id");

      // Faire une requête Ajax vers le contrôleur pour obtenir les compétences
      $.ajax({
        url: "/competences/" + sous_categorie_id,
        type: "GET",
        dataType: "json",
        success: function(data) {

          // Vider l'élément competences
          competences.innerHTML = "";
          // Afficher les compétences reçues
          afficherCompetences(data);
        },
        error: function(error) {
          console.log(error);
        }
      });
    });

  // Fonction qui affiche les compétences dans des cases à cocher
function afficherCompetences(data) {
    // Parcourir les données reçues
    data.forEach(function(comp) {

      // Créer un élément div pour chaque compétence
      let div = document.createElement("div");
      // Créer une case à cocher pour chaque compétence
      let checkbox = document.createElement("input");
      checkbox.type = "checkbox";
      checkbox.name = "competence[]";

      checkbox.value = comp.id;
      checkbox.id = "competence-" + comp.id;
      // Créer un label pour chaque case à cocher
      let label = document.createElement("label");
      label.htmlFor = "competence-" + comp.id;
      label.textContent = comp.nom;
      // Ajouter la case à cocher et le label à l'élément div
      div.appendChild(checkbox);
      div.appendChild(label);
      // Ajouter l'élément div à l'élément competences
      competences.appendChild(div);
    });
  }
  // utility function returning a random item from the input array


});


