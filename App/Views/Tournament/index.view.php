<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Tournament[] $tournaments */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>

<div class="container">
    <h1>Turnaje</h1>
    <p>
        <?php if ($isAdmin) { ?>
            <a href="<?= $link->url('tournament.create') ?>" class="btn">Pridať turnaj</a>
        <?php } ?>
    </p>

    <?php if (count($tournaments) == 0) { ?>
        <p>Zatiaľ nie sú pridané žiadne turnaje.</p>
    <?php } else { ?>
        <div class="tournament-toolbar">
            <input type="text" id="tournament-search" placeholder="Hľadať podľa názvu, hry alebo miesta...">
            <select id="tournament-game-filter">
                <option value="">Všetky hry</option>
            </select>
            <span id="tournament-summary"></span>
        </div>
        <div class="tournaments-list">
            <table class="tournaments-table" id="tournaments-table">
                <thead>
                <tr>
                    <th data-sort = "name" >Názov</th>
                    <th data-sort = "game" >Hra</th>
                    <th data-sort = "date" >Začiatok</th>
                    <th data-sort = "location" >Miesto</th>
                    <th data-sort = "maxTeams" >Max. tímov</th>
                    <th data-sort = "prize" >Odmena</th>
                    <?php if ($isAdmin) { ?>
                        <th>Akcie</th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tournaments as $tournament) { ?>
                    <tr>
                        <!-- e je jedna z ochran pred XSS aby sa nespustali skripty kedze to je formular -->
                        <td><?= e($tournament->getName()) ?></td>
                        <td><?= e($tournament->getGame()) ?></td>
                        <!-- Data html ignoruje, a potom js si moze zobrat len value -->
                        <!-- PC: "2026-11-13" Uzivatel: 13.11.2026< -->
                        <td data-value="<?= e($tournament->getStartDate()) ?>"><?= e(date('d.m.Y', strtotime($tournament->getStartDate()))) ?></td>
                        <td><?= e($tournament->getLocation()) ?></td>
                        <td data-value ="<?= e($tournament->getMaxTeams()) ?>"><?= e($tournament->getMaxTeams()) ?></td>
                        <td data-value ="<?= e($tournament->getPrize()) ?>"><?= e($tournament->getPrize()) ?> eur</td>
                        <?php if ($isAdmin) { ?>
                            <td class="tournaments-actions">
                                <a href="<?= $link->url('tournament.edit', ['id' => $tournament->getId()]) ?>"
                                   class="btn">Upraviť</a>
                                <form action="<?= $link->url('tournament.delete') ?>" method="post">
                                    <input type="hidden" name="id" value="<?= e($tournament->getId()) ?>">
                                    <button type="submit" class="btn">Zmazať</button>
                                </form>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
