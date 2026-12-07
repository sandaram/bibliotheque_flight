const { createApp, ref, computed, onMounted } = Vue;

const API = 'http://localhost:8000/api/formations';

const FormationCard = {
    props: { formation: { type: Object, required: true } },
    template: `
        <article class="card">
            <h2>{{ formation.titre }}</h2>
            <p>{{ formation.description }}</p>
            <span class="badge">{{ formation.niveau }}</span>
        </article>
    `
};

createApp({
    components: { FormationCard },

    setup() {
        const formations = ref([]);
        const chargement = ref(true);
        const erreur     = ref('');
        const filtre     = ref('Tous');
        const recherche  = ref(''); 
        const niveaux    = ['Tous', 'L1', 'L2', 'L3'];
        const nouvelleFormation = ref({ titre: '', description: '', niveau: 'L1' });

        // 2. Computed combinant Niveau + Recherche par titre
        const formationsFiltrees = computed(() => {
            return formations.value.filter(f => {
                const correspondNiveau = filtre.value === 'Tous' || f.niveau === filtre.value;
                const correspondTitre  = f.titre.toLowerCase().includes(recherche.value.toLowerCase());
                return correspondNiveau && correspondTitre;
            });
        });

        onMounted(async () => {
            try {
                const reponse = await fetch(API);
                if (!reponse.ok) throw new Error('HTTP ' + reponse.status);
                formations.value = await reponse.json();
            } catch (e) {
                erreur.value = 'Erreur de chargement : ' + e.message;
            } finally {
                chargement.value = false;
            }
        });

        // Dans setup() :


const ajouterFormation = async () => {
    try {
        const reponse = await fetch(API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(nouvelleFormation.value)
        });

        if (!reponse.ok) throw new Error('Erreur lors de la création');

        const formationCreee = await reponse.json();
        
        // Mise à jour de la liste locale sans recharger
        formations.value.push(formationCreee);

        // Réinitialisation du formulaire
        nouvelleFormation.value = { titre: '', description: '', niveau: 'L1' };
    } catch (e) {
        alert(e.message);
    }
};

return { 
    formationsFiltrees, chargement, erreur, filtre, recherche, niveaux,
    nouvelleFormation, ajouterFormation 
};
    }
}).mount('#app');