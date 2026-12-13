<?php /* Gemeinsame Vorlage für das Kontaktformular. */ ?>        <section class="contact-form-section" id="kontaktformular" aria-labelledby="formular-titel">
            <div class="container contact-section">
                <h2 id="formular-titel">Schreib uns</h2>
                <p class="contact-note">
                    Schreib uns, wobei wir dir helfen können. Felder mit * sind Pflichtfelder.
                </p>

                <?php if ($sent): ?>
                    <p class="contact-feedback contact-success" role="status">
                        Danke! Deine Nachricht wurde gespeichert.
                    </p>
                <?php elseif ($formError !== '' || $errors !== []): ?>
                    <p class="contact-feedback contact-error" role="alert">
                        <?= contactEscape($formError !== '' ? $formError : 'Bitte prüfe die markierten Felder.') ?>
                    </p>
                <?php endif; ?>

                <form class="contact-form" method="post" novalidate action="<?= contactEscape($contactPage) ?>#kontaktformular">
                    <input type="hidden" name="token" value="<?= contactEscape($_SESSION['contact_token']) ?>">

                    <?php foreach ($fields as $name => [$label, $type, $autocomplete, $maxLength, $required]): ?>
                        <?php
                        $wide = in_array($name, ['subject', 'message'], true);
                        $invalid = isset($errors[$name]);
                        ?>

                        <div class="contact-field<?= $wide ? ' contact-wide' : '' ?>">
                            <label for="<?= $name ?>">
                                <?= $label ?>
                                <?php if ($required): ?>
                                    <span aria-hidden="true">*</span>
                                <?php else: ?>
                                    <small>(optional)</small>
                                <?php endif; ?>
                            </label>

                            <?php if ($type === 'textarea'): ?>
                                <textarea id="<?= $name ?>" name="<?= $name ?>" rows="6"
                                          maxlength="<?= $maxLength ?>" required
                                          <?= $invalid ? 'aria-invalid="true" aria-describedby="' . $name . '-error"' : '' ?>><?= contactEscape($form[$name]) ?></textarea>
                            <?php else: ?>
                                <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>"
                                       autocomplete="<?= $autocomplete ?>" maxlength="<?= $maxLength ?>"
                                       value="<?= contactEscape($form[$name]) ?>"
                                       <?= $required ? 'required' : '' ?>
                                       <?= $invalid ? 'aria-invalid="true" aria-describedby="' . $name . '-error"' : '' ?>>
                            <?php endif; ?>

                            <?php if ($invalid): ?>
                                <p id="<?= $name ?>-error" class="contact-error">
                                    <?= contactEscape($errors[$name]) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="contact-wide">
                        <button class="button button-dark" type="submit">
                            Nachricht senden <span aria-hidden="true">↗</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
