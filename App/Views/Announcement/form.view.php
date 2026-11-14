<?php

// Poznámka: tento súbor vznikol s pomocou AI (Claude), kód som skontroloval a rozumiem mu.
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Announcement $announcement */
/** @var \App\Models\Tournament[] $tournaments */
/** @var string|null $error */
?>

<div class="container">
    <!--Ak neexistuje ID tak pridavamen novy oznam, inak upravujeme-->
    <h1><?= $announcement->getId() === null ? 'Pridať oznam' : 'Upraviť oznam' ?></h1>

    <?php if (!empty($error)) { ?>
        <p class="form-error"><?= e($error) ?></p>
    <?php } ?>

    <?php if (count($tournaments) == 0) { ?>
        <p>Oznam sa musí viazať na turnaj. Najprv
            <a href="<?= $link->url('tournament.create') ?>">pridaj turnaj</a>.</p>
    <?php } else { ?>
        <form action="<?= $link->url('announcement.store') ?>" method="post" class="tournament-form">
            <input type="hidden" name="id" value="<?= e($announcement->getId()) ?>">

            <!--Vybera turnaja + foreign key -->
            <label for="tournament_id">Turnaj</label>
            <select id="tournament_id" name="tournament_id" required>
                <option value="">-- vyber turnaj --</option>
                <?php foreach ($tournaments as $tournament) { ?>
                    <option value="<?= e($tournament->getId()) ?>"
                            <?= $tournament->getId() == $announcement->getTournamentId() ? 'selected' : '' ?>>
                        <?= e($tournament->getName()) ?>
                    </option>
                <?php } ?>
            </select>

            <label for="title">Nadpis</label>
            <input type="text" id="title" name="title" maxlength="200" required
                   value="<?= e($announcement->getTitle()) ?>">

            <label for="content">Text oznamu</label>
            <textarea id="content" name="content" rows="5" required><?= e($announcement->getContent()) ?></textarea>

            <label for="published_at">Dátum</label>
            <input type="date" id="published_at" name="published_at" required
                   value="<?= e($announcement->getPublishedAt()) ?>">

            <div class="tournament-form-buttons">
                <button type="submit" class="btn">Uložiť</button>
                <a href="<?= $link->url('announcement.index') ?>" class="btn">Zrušiť</a>
            </div>
        </form>
    <?php } ?>
</div>