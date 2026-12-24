


<!DOCTYPE html>
<html lang="fr" style="color-scheme: dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord - Gestion des équipements</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0f0f0f] text-neutral-100 md:flex">

  <aside class="p-4 md:w-60">
    <p class="mb-6 px-4 text-xl font-bold">Parc<span class="text-red-500">Manager</span></p>
    <nav class="flex flex-wrap gap-1 md:flex-col">
      <a href="index.php" class="rounded-full px-4 py-2 bg-[#272727]">Tableau de bord</a>
      <a href="equipements.php" class="rounded-full px-4 py-2 text-neutral-400 hover:bg-[#222222]">Équipements</a>
      <a href="create.php" class="rounded-full px-4 py-2 text-neutral-400 hover:bg-[#222222]">Ajouter</a>
    </nav>
  </aside>

  <main class="flex-1 p-4 md:p-8">
    <header class="mb-8 flex flex-wrap justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold">Tableau de bord</h1>
        <p class="text-neutral-400">Vue d'ensemble du parc</p>
      </div>
      <a href="create.php" class="self-center rounded-full bg-white px-4 py-2 text-black">+ Ajouter</a>
    </header>





    <section class="mb-4 rounded-2xl bg-[#181818] p-6">
      <p class="text-neutral-400">Total des équipements</p>
      <p class="text-6xl font-bold"><?php echo mysqli_num_rows($result) ?></p>
    </section>




    <section class="grid gap-4 sm:grid-cols-3">
        <a href="equipements.html?etat=en_ligne" class="block rounded-2xl bg-[#181818] p-5 hover:bg-[#222222]">
          <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            <span class="text-sm text-neutral-400">En ligne</span>
          </div>
          <p class="mt-3 text-4xl font-semibold">17</p>
          <div class="mt-4 h-1 rounded-full bg-[#303030]">
            <div class="h-1 rounded-full bg-green-500" style="width: 71%"></div>
          </div>
        </a>
        <a href="equipements.html?etat=hors_ligne" class="block rounded-2xl bg-[#181818] p-5 hover:bg-[#222222]">
          <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-red-500"></span>
            <span class="text-sm text-neutral-400">Hors ligne</span>
          </div>
          <p class="mt-3 text-4xl font-semibold">4</p>
          <div class="mt-4 h-1 rounded-full bg-[#303030]">
            <div class="h-1 rounded-full bg-red-500" style="width: 17%"></div>
          </div>
        </a>
        <a href="equipements.html?etat=maintenance" class="block rounded-2xl bg-[#181818] p-5 hover:bg-[#222222]">
          <div class="flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-yellow-500"></span>
            <span class="text-sm text-neutral-400">En maintenance</span>
          </div>
          <p class="mt-3 text-4xl font-semibold">3</p>
          <div class="mt-4 h-1 rounded-full bg-[#303030]">
            <div class="h-1 rounded-full bg-yellow-500" style="width: 12%"></div>
          </div>
        </a>
    </section>



    <section class="mt-8">
      <div class="mb-2 flex justify-between">
        <h2 class="text-lg font-semibold">Aperçu des équipements</h2>
        <a href="equipements.html" class="text-sm text-red-500">Voir tout</a>
      </div>
        <a href="modifier.html?id=1" class="flex items-center gap-4 rounded-xl p-3 hover:bg-[#222222]">
          <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#272727]">R</span>
          <div class="flex-1">
            <p class="font-medium">Routeur principal</p>
            <p class="text-sm text-neutral-400">Salle serveur</p>
          </div>
          <span class="text-sm text-green-400">En ligne</span>
        </a>
        <a href="modifier.html?id=2" class="flex items-center gap-4 rounded-xl p-3 hover:bg-[#222222]">
          <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#272727]">I</span>
          <div class="flex-1">
            <p class="font-medium">Imprimante RH</p>
            <p class="text-sm text-neutral-400">Bureau 101</p>
          </div>
          <span class="text-sm text-red-400">Hors ligne</span>
        </a>
        <a href="modifier.html?id=3" class="flex items-center gap-4 rounded-xl p-3 hover:bg-[#222222]">
          <span class="grid h-10 w-10 place-items-center rounded-lg bg-[#272727]">S</span>
          <div class="flex-1">
            <p class="font-medium">Switch atelier</p>
            <p class="text-sm text-neutral-400">Atelier</p>
          </div>
          <span class="text-sm text-yellow-400">En maintenance</span>
        </a>
    </section>
  </main>
</body>
</html>
