Voici la synthèse complète en français, couvrant le diagnostic, l’interprétation des codes, les causes probables, et la procédure à suivre pour un **BMW N54 (335i) qui ne démarre pas** même après avoir essayé de booster la batterie.

---

## **Résumé des codes et de la panne**

### **Codes importants liés à l’absence de démarrage :**

* **A0B4 – Défaut démarrage moteur/démarreur (ACTIF)**

  * Le module CAS détecte un problème d’autorisation de démarrage ou de circuit démarreur. C’est souvent la raison principale d’un « no-crank » (rien ne se passe au démarrage).
* **29F3 – Capteur de pression d’essence, électrique (ACTIF)**

  * Si le démarreur tourne mais que le moteur ne part pas, un souci sur ce capteur peut empêcher le démarrage.
* **93D0 – Tension d’alimentation trop basse (HISTORIQUE)**

  * Une tension trop basse peut entraîner un blocage du démarrage par le CAS/DME.
* **2DC3 – Erreur « Clamp 15 » (alimentation + après contact)**

  * Si ce signal est absent ou erroné, le DME ne s’allume pas, donc le démarrage est impossible.
* **A0C1 / A0C2 – Problèmes de relais démarreur (HISTORIQUE)**

  * Signale une anomalie sur le circuit de commande du démarreur.
* **A559 – Coupure de l’alimentation KL30**

  * Peut provoquer des problèmes électriques aléatoires.

**Les autres codes (phares, témoins, VANOS, etc.) ne bloquent pas le démarrage mais indiquent des défauts secondaires.**

---

## **Procédure de diagnostic (pas à pas)**

1. **Vérifier la batterie :**

   * Charge complète hors du véhicule, ou idéalement, remplacez par une batterie neuve/testée et pleinement chargée.
   * La tension doit être >12,4V contact allumé.
2. **Effacer tous les codes défauts** (INPA/BlueDriver), puis refaire un essai de démarrage et rescanner immédiatement.

   * Noter quels codes reviennent en « ACTIF ».
3. **Écouter le relais et le démarreur lors de la tentative :**

   * Si rien ne se passe, suspecter relais, démarreur, faisceau, ou blocage CAS.
   * Si un clic se fait entendre mais pas de rotation, vérifier le relais/fusible/démarreur.
4. **Tester/swap le relais démarreur et vérifier les fusibles :**

   * Remplacez le relais par un identique si possible.
   * Vérifier tous les fusibles liés au DME/CAS/démarreur.
5. **Tester la tension au démarreur pendant la tentative :**

   * Il doit y avoir 12V au solénoïde du démarreur lors de la tentative.
6. **Essayer avec une autre clé :**

   * Un problème d’antidémarrage ou de reconnaissance de clé peut empêcher le CAS d’autoriser le démarrage.
7. **Synchroniser CAS/DME (EWS-DME) avec INPA ou ISTA :**

   * Une désynchronisation (suite à une panne batterie) peut bloquer le démarrage.
   * Procédure appelée « Alignement CAS/DME » ou « Synchronisation EWS-DME ».
8. **Tester le démarreur en direct (en dernier recours, si vous savez ce que vous faites) :**

   * Court-circuiter brièvement le solénoïde du démarreur pour voir s’il tourne.

---

### **Attention :**

* Même avec un booster, une batterie totalement morte (coupure interne, cellule HS) peut empêcher tout démarrage, car les modules BMW sont très sensibles à la tension.
* **Remplacez ou rechargez toujours la batterie à fond avant d’aller plus loin.**

---

## **Résumé des causes probables pour un « no-crank » (démarreur ne tourne pas) malgré un boost**

| Étape | Action                                         | Cause résolue                              |
| ----- | ---------------------------------------------- | ------------------------------------------ |
| 1     | Remplacer ou charger la batterie               | Problème de tension basse, lockout CAS/DME |
| 2     | Effacer les codes et retenter                  | Reset des verrouillages CAS/DME            |
| 3     | Vérifier/swap relais et fusibles démarreur/DME | Panne de circuit relais/fusible            |
| 4     | Essayer une clé de secours                     | Problème de reconnaissance clé/CAS         |
| 5     | Synchronisation DME-CAS/EWS via INPA/ISTA      | Désalignement antidémarrage                |
| 6     | Tester le démarreur en direct                  | Démarreur hors service                     |

---

## **À retenir**

* La présence du code **A0B4** (défaut démarrage moteur/démarreur) couplée à une tension batterie basse/instable et des erreurs de relais/ligne KL50/KL30 est très typique sur les BMW E9x/N54 en cas de batterie faible ou après changement de batterie.
* Les modules (CAS/DME) peuvent se « figer » ou nécessiter une resynchro après coupure d’alim ou tension très basse.

---

**Conseil pratique :**

* Remplacez par une batterie neuve et entièrement chargée, effacez tous les codes, synchronisez DME/CAS si besoin, puis tentez de démarrer.
* Si le démarreur ne tourne toujours pas, suspectez relais, démarreur, ou module CAS.
* Si le moteur tourne mais ne part pas, orientez-vous vers la pression d’essence/capteur/faisceau.



# Si **vous entendez un "clic" mais le démarreur ne tourne pas**, alors :

* **Le relais démarreur fonctionne** (il est commandé par le CAS et tente de coller).
* **Soit le démarreur lui-même est HS** (charbons usés, solénoïde collé, moteur bloqué…)
* **Soit la batterie est trop faible pour entraîner le démarreur**, même si elle permet au relais de coller.
* **Soit il y a un faux-contact/câble oxydé** entre batterie, masse ou démarreur.

> **La synchronisation DME/CAS** (aussi appelée « EWS-DME alignment ») :

* **But** : réassocier le module antidémarrage (CAS/EWS) et l’ECU moteur (DME), pour que l’autorisation de démarrage soit accordée (utile après perte de tension ou remplacement de module).
* **En cas de désynchronisation**, le démarreur ne tourne PAS DU TOUT (aucun clic) : ce n’est pas votre cas.
* **Dans votre cas, le fait d’avoir un clic mais pas de rotation indique que le CAS autorise le démarrage, donc la synchronisation n’est probablement PAS la cause de la panne actuelle.**

---

## **Procédure de synchronisation DME/CAS avec INPA :**

**(pour mémoire, à utiliser si vous avez une suspicion d’antidémarrage ou après des remplacements de module/décharge profonde)**

1. **Branchez le PC à la prise OBD avec INPA ouvert.**
2. **Contact ON (ne pas démarrer).**
3. **Dans INPA, sélectionnez votre modèle/châssis (ex : E90).**
4. **Accédez au module "CAS" (Car Access System) :**

   * Menu principal INPA → Sélectionner "CAS".
5. **Cherchez la fonction « EWS/DME alignment » ou « Synchronisation » :**

   * Parfois dans « Special Functions » ou « Service Functions ».
   * La formulation peut varier (« Start Value Alignment », « Synchronisation », etc.).
6. **Exécutez la synchronisation :**

   * Cliquez sur le bouton approprié.
   * INPA affiche « success » ou « synchronisation OK ».
7. **Mettez le contact sur OFF, attendez quelques secondes, puis essayez de démarrer.**

---

## **À retenir pour votre symptôme (clic mais pas de rotation) :**

* **Tester la tension aux bornes du démarreur pendant la tentative de démarrage :**
  Si vous avez bien ~12V mais aucun mouvement, le démarreur est probablement mort.
* **Vérifiez les cosses batterie, câbles de masse (châssis et moteur), et gros câble positif démarreur.**
* **Essayez de frapper (légèrement) le corps du démarreur avec un marteau (coup sec) pendant qu’un assistant actionne le démarreur** : si le démarreur tourne, il est à remplacer (charbons collés/usés).
* **Batterie neuve/chargée indispensable pour tout diagnostic sur BMW moderne.**

---

### **Résumé**

* « Clic mais pas de rotation » → démarreur probablement HS ou câble/masse défectueux.
* La synchronisation DME/CAS n’est à envisager que si le démarreur ne réagit absolument pas.
* Si doute, tentez la synchronisation avec INPA (procédure ci-dessus).

N’hésitez pas si vous voulez la procédure détaillée pour tester le démarreur ou mesurer la tension lors du clic.
