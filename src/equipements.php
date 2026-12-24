<?require 'connect.php';

var_dump($devices[0]['Serial']);
?>
<!DOCTYPE html>
<html lang="fr" style="color-scheme: dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Équipements - Gestion des équipements</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0f0f0f] text-neutral-100 md:flex">



<aside class="p-4 md:w-60">
    <p class="mb-6 px-4 text-xl font-bold">Parc<span class="text-red-500">Manager</span></p>
    <nav class="flex flex-wrap gap-1 md:flex-col">
      <a href="index.php" class="rounded-full px-4 py-2 text-neutral-400 hover:bg-[#222222]">Tableau de bord</a>
      <a href="equipements.php" class="rounded-full px-4 py-2 bg-[#272727]">Équipements</a>
      <a href="create.php" class="rounded-full px-4 py-2 text-neutral-400 hover:bg-[#222222]">Ajouter</a>
    </nav>
  </aside>

  <main class="min-w-0 flex-1 p-4 md:p-8">
    <header class="mb-6 flex flex-wrap justify-between gap-4">
      <h1 class="text-2xl font-bold">Liste des équipements</h1>
      <a href="create.php" class="rounded-full bg-white px-4 py-2 text-black">+ Ajouter</a>
    </header>



    <form method="get" action="equipements.html" class="mb-4 flex flex-wrap gap-3 text-sm">
      <input type="search" name="q" placeholder="Rechercher par nom..." class="flex-1 rounded-full bg-[#181818] px-4 py-2">
      <select name="etat" class="rounded-full bg-[#181818] px-4 py-2">
        <option value="">Tous les états</option>
        <option value="en_ligne">En ligne</option>
        <option value="hors_ligne">Hors ligne</option>
        <option value="maintenance">En maintenance</option>
      </select>
      <button type="submit" class="rounded-full bg-[#272727] px-4 py-2">Filtrer</button>
      <a href="equipements.php" class="py-2 text-neutral-400">Réinitialiser</a>
    </form>

    <!-- Tableau -->
    <div class="overflow-x-auto sm:w-max md:w-full rounded-2xl bg-[#181818] p-2">
      <table class="w-full whitespace-nowrap text-left text-sm">
        <thead class="text-neutral-400">
          <tr>
            <th class="p-4">Nom</th>
            <th class="p-4">Numéro de série</th>
            <th class="p-4">État</th>
            <th class="p-4">Lieu</th>
            <th class="p-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          
          <? foreach ($devices as $device ) { ?>
            
          <tr class="border-t border-[#272727] hover:bg-[#222222]">
            <td class="p-4 font-medium"><?= $device['device']?></td>
            <td class="p-4 text-neutral-400"><?= $device['Serial']?></td>
            <? if ($device['Serial']=='Online') {?>
                               <td class="p-4"><span class="rounded-full bg-emerald-950 px-3 py-1 text-emerald-400">Online</span></td>

             <?   }else if ( $device['Serial']=='Offline') {?>
                                <td class="p-4"><span class="rounded-full bg-rose-950 px-3 py-1 text-rose-400">Hors ligne</span></td>
            <?  }else {?>

                                <td class="p-4"><span class="rounded-full bg-amber-950 px-3 py-1 text-amber-400">En maintenance</span></td>
                
              <?  }?>
            

            <td class="p-4"><?= $device['local'] ?></td>
            <td class="p-4">
              <a href="modifier.html?id=1" class="mr-3 text-red-500 hover:underline">Modifier</a>
              <a href="supprimer.html?id=1" class="text-rose-400 hover:underline">Supprimer</a>
            </td>
          </tr>
          <? } ?>
          
        
        </tbody>
      </table>
    </div>

    <!-- Message liste vide : retirer la classe "hidden" et masquer le tableau -->
    <div class="hidden rounded-2xl bg-[#181818] p-10 text-center">
      <p class="text-lg font-semibold">Aucun équipement trouvé</p>
      <p class="text-neutral-400">Modifiez votre recherche ou ajoutez un équipement.</p>
    </div>
  </main>
</body>
</html>
