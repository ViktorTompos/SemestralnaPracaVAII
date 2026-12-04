<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Announcement[] $announcements */
/** @var \Framework\Auth\AppUser $user */

$isAdmin = $user->isLoggedIn() && $user->isAdmin();
?>

<div class="container">
    <h1>Oznamy organizátora</h1>

    <p>
        <?php if ($isAdmin) { ?>
            <a href="<?= $link->url('announcement.create') ?>" class="btn">Pridať oznam</a>
        <?php } ?>
    </p>

    <?php if (count($announcements) == 0) { ?>
        <p>Zatiaľ nie sú pridané žiadne oznamy.</p>
    <?php } else { ?>
        <div class="tournaments-list">
            <table class="tournaments-table">
                <thead>
                <tr>
                    <th>Turnaj</th>
                    <th>Nadpis</th>
                    <th>Text</th>
                    <th>Dátum</th>
                    <?php if ($isAdmin) { ?>
                        <th>Akcie</th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($announcements as $announcement) { ?>
                    <?php $tournament = $announcement->getTournament(); ?>
                    <tr>
                        <!-- e je jedna z ochran pred XSS aby sa nespustali skripty kedze to je formular -->
                        <td><?= e($tournament->getName()) ?></td>
                        <td><?= e($announcement->getTitle()) ?></td>
                        <td><?= e($announcement->getContent()) ?></td>
                        <td><?= e(date('d.m.Y', strtotime($announcement->getPublishedAt()))) ?></td>
                        <?php if ($isAdmin) { ?>
                            <td class="tournaments-actions">
                                <a href="<?= $link->url('announcement.edit', ['id' => $announcement->getId()]) ?>"
                                   class="btn">Upraviť</a>
                                <form action="<?= $link->url('announcement.delete') ?>" method="post">
                                    <input type="hidden" name="id" value="<?= e($announcement->getId()) ?>">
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
