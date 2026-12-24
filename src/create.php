<!DOCTYPE html>
<html lang="fr" style="color-scheme: dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un équipement</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0f0f] text-neutral-100">
  <!-- Modal -->
  <div class="flex min-h-screen items-center justify-center p-4">
    <div role="dialog" aria-modal="true" aria-labelledby="titre" class="w-full max-w-lg rounded-2xl bg-[#181818] p-6">
      <div class="mb-6 flex justify-between">
        <h1 id="titre" class="text-lg font-bold">Ajouter un équipement</h1>
        <a href="equipements.html" aria-label="Fermer" class="text-2xl text-neutral-400">&times;</a>
      </div>

      <form method="post" action="">
        <label for="nom" class="mb-1 block text-sm">Nom</label>
        <input id="nom" name="nom" type="text" required placeholder="Ex. : Routeur principal" class="mb-4 w-full rounded-xl bg-[#272727] p-3">
        <label for="numero_serie" class="mb-1 block text-sm">Numéro de série</label>
        <input id="numero_serie" name="numero_serie" type="text" required placeholder="Ex. : SN-RT-00125" class="mb-4 w-full rounded-xl bg-[#272727] p-3">
        <label for="etat" class="mb-1 block text-sm">État</label>
        <select id="etat" name="etat" required class="mb-4 w-full rounded-xl bg-[#272727] p-3">
          <option value="">-- Choisir un état --</option>
          <option value="en_ligne">En ligne</option>
          <option value="hors_ligne">Hors ligne</option>
          <option value="maintenance">En maintenance</option>
        </select>
        <label for="lieu_id" class="mb-1 block text-sm">Lieu</label>
        <select id="lieu_id" name="lieu_id" required class="mb-4 w-full rounded-xl bg-[#272727] p-3">
          <option value="">-- Choisir un lieu --</option>
          <option value="1">Salle serveur</option>
          <option value="2">Bureau 101</option>
          <option value="3">Atelier</option>
        </select>
        <div class="flex justify-end gap-3">
          <a href="equipements.html" class="rounded-full bg-[#272727] px-4 py-2">Annuler</a>
          <button type="submit" class="rounded-full bg-white px-4 py-2 text-black">Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
