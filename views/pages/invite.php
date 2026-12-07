<main id="main" class="site-main">
    <div class="container container--text">
        <?php
        $breadcrumbs = [
            ['label' => 'Mine grupper', 'path' => '/home'],
            ['label' => $group['name'], 'path' => '/group?id=' . $group['group_id']],
            ['label' => 'Inviter', 'path' => '/invite?group_id=' . $group['group_id']],
        ];
        require __DIR__ . '/../partials/breadcrumbs.php';
        ?>

        <header class="page-header">
            <p class="group-label"><?= e($group['name']) ?> · kun for admins</p>
            <h1>Inviter nye medlemmer</h1>
            <p>Inviter nye medlemmer ved at sende et link direkte via e-mail eller ved selv at kopiere og dele det. Linket virker én gang og udløber efter 7 dage.</p>
        </header>

        <div class="card-stack">
        <section class="card flow" aria-labelledby="email-heading">
                <h2 id="email-heading">Send invitation via e-mail</h2>

                <p>
                    Indtast e-mailadressen på den person, du vil invitere.
                    Personen får et link, som kan bruges én gang og udløber efter 7 dage.
                </p>

                <form class="flow" action="<?= url('/invite/email') ?>" method="post">
                    <?= \PostCard\Core\Csrf::field() ?>

                    <input
                        type="hidden"
                        name="group_id"
                        value="<?= e($group['group_id']) ?>"
                    >

                    <div class="field">
                        <label class="field__label" for="invite-email">E-mailadresse</label>
                        <input
                            class="field__input"
                            id="invite-email"
                            name="email"
                            type="email"
                            placeholder="navn@eksempel.dk"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >
                    </div>

                    <button class="button button--primary" type="submit">
                        Send invitation
                    </button>
                </form>
            </section>

            <section class="card flow" aria-labelledby="new-heading">
                <h2 id="new-heading">Nyt invitationslink</h2>

                <p>
                    Har du ikke mulighed for at sende en e-mail?
                    Opret et invitationslink her, og del det i en privat besked,
                    SMS eller Messenger. Linket kan kun bruges én gang
                    og udløber efter 7 dage.
                </p>


                <?php /*
                     The server makes a random token, saves only its hash (invitations.token_hash)
                     and shows the full link once, right after this form is sent. */ ?>
                <form action="<?= url('/invite') ?>" method="post">
                    <?= \PostCard\Core\Csrf::field() ?>
                    <input type="hidden" name="group_id" value="<?= e($group['group_id']) ?>">
                    <button class="button button--primary" type="submit">Lav et link</button>
                </form>

                <?php if ($inviteLink !== null): ?>
                    <div class="alert flow">
                        <p><strong>Dit link er klar.</strong> Kopiér det nu – du kan ikke se det igen.</p>
                        <div class="copy-link">
                            <label class="visually-hidden" for="invite-link">Invitationslink</label>
                            <input class="field__input copy-link__input js-copy-input" id="invite-link" type="text" readonly
                                value="<?= e($inviteLink) ?>">
                            <button class="button button--secondary js-copy-button" type="button">Kopiér link</button>
                        </div>
                        <?php /* Filled by copy-link.js: "Linket er kopieret." */ ?>
                        <p class="meta js-copy-status" role="status"></p>
                    </div>
                
                    <?php endif; ?>
            </section>


            <section class="card" aria-labelledby="sent-heading">

                <h2 class="section-title" id="sent-heading">Dine links</h2>

                <?php if ($inviteMessage !== null): ?>
                    <?php
                    $flashMessage = $inviteMessage;
                    $flashType = 'success';
                    $flashLink = null;
                    require __DIR__ . '/../partials/flash.php';
                    ?>
                <?php endif; ?>
                <?php if ($inviteError !== null): ?>
                    <?php
                    $flashMessage = $inviteError;
                    $flashType = 'error';
                    $flashLink = null;
                    require __DIR__ . '/../partials/flash.php';
                    ?>
                <?php endif; ?>

                <?php /* Invitations for this group, newest first.
                     Status: used_at set = "Brugt", expires_at passed = "Udløbet", else "Venter".
                     Only a waiting link has "Annuller". */ ?>
                <?php if ($invitations === []): ?>
                    <p>Du har ikke lavet nogen links endnu.</p>
                <?php else: ?>
                    <ul class="divided-list">
                        <?php foreach ($invitations as $invitation): ?>
                            <li class="flow">
                                <p>Lavet <time datetime="<?= e($invitation['created_at']) ?>"><?= danishDate($invitation['created_at']) ?></time></p>

                                <?php if ($invitation['status'] === 'waiting'): ?>
                                    <p class="meta">Venter · udløber <time datetime="<?= e($invitation['expires_at']) ?>"><?= danishDate($invitation['expires_at'], 'd. MMM') ?></time></p>
                                    <?php /* Sets expires_at to now, so the link stops working
                                         (it is then shown as "Udløbet"). For a link sent to the wrong person. */ ?>
                                    <form class="js-confirm" action="<?= url('/cancel-invitation') ?>" method="post"
                                        data-confirm="Vil du annullere linket? Det kan ikke bruges bagefter." data-confirm-button="Ja, annuller linket">
                                        <?= \PostCard\Core\Csrf::field() ?>
                                        <input type="hidden" name="invitation_id" value="<?= e($invitation['invitation_id']) ?>">
                                        <input type="hidden" name="group_id" value="<?= e($group['group_id']) ?>">
                                        <button class="button button--secondary" type="submit">Annuller link</button>
                                    </form>
                                <?php elseif ($invitation['status'] === 'used'): ?>
                                    <p class="meta">Brugt <time datetime="<?= e($invitation['used_at']) ?>"><?= danishDate($invitation['used_at'], 'd. MMM') ?></time></p>
                                <?php else: ?>
                                    <p class="meta">Udløbet <time datetime="<?= e($invitation['expires_at']) ?>"><?= danishDate($invitation['expires_at'], 'd. MMM') ?></time> uden at blive brugt</p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>