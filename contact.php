<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

// The demo has no mail server and no table for messages: the form is validated
// and acknowledged, but nothing is sent or stored.
$old = ['name' => '', 'city' => '', 'email' => '', 'message' => ''];
$errors = [];
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if ($old['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address, like name@example.com.';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Please write a message of at least 10 characters.';
    }
    if (!$errors) {
        $sent = true;
        $old = ['name' => $old['name'], 'city' => '', 'email' => '', 'message' => ''];
    }
}

function field_attrs(array $errors, string $name): string
{
    return isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="err-' . $name . '"' : '';
}
function field_error(array $errors, string $name): void
{
    if (isset($errors[$name])) {
        echo '<p class="field-error" id="err-' . $name . '">' . e($errors[$name]) . '</p>';
    }
}

page_start('Contact', 'contact', ['description' => 'Contact Progress Business Company.']);
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Contact</p>
    <h1>Let&rsquo;s talk about your business</h1>
    <p>Tell us where you are today and where you want to be. We answer every message within one working day.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container contact-layout">
    <form class="card card-pad" id="form_contact" method="post" action="<?php echo e(url('contact.php')); ?>" novalidate>
      <h2 class="mt-0">Send us a message</h2>
      <?php if ($sent) {
          alert('success', 'Thank you, ' . $old['name'] . '! Your message was received. (This is a demo site, so the message is not actually sent or stored.)');
      } elseif ($errors) {
          alert('error', 'Please check the highlighted fields and try again.');
      } ?>
      <div class="form-grid cols-2">
        <div class="field">
          <label for="ct-name">Your name <span class="req" aria-hidden="true">*</span></label>
          <input id="ct-name" type="text" name="name" autocomplete="name" required value="<?php echo e($sent ? '' : $old['name']); ?>"<?php echo field_attrs($errors, 'name'); ?>>
          <?php field_error($errors, 'name'); ?>
        </div>
        <div class="field">
          <label for="ct-city">Your city</label>
          <input id="ct-city" type="text" name="city" autocomplete="address-level2" value="<?php echo e($old['city']); ?>">
        </div>
        <div class="field span-2">
          <label for="ct-email">Your email <span class="req" aria-hidden="true">*</span></label>
          <input id="ct-email" type="email" name="email" autocomplete="email" required value="<?php echo e($old['email']); ?>"<?php echo field_attrs($errors, 'email'); ?>>
          <?php field_error($errors, 'email'); ?>
        </div>
        <div class="field span-2">
          <label for="ct-message">Your message <span class="req" aria-hidden="true">*</span></label>
          <textarea id="ct-message" name="message" class="message" required minlength="10" maxlength="3000"<?php echo field_attrs($errors, 'message'); ?>><?php echo e($old['message']); ?></textarea>
          <?php field_error($errors, 'message'); ?>
        </div>
        <div class="span-2 hero-actions actions-end">
          <button class="btn btn-ghost" type="reset">Clear</button>
          <button class="btn btn-primary" type="submit"><?php echo icon('mail'); ?> Send message</button>
        </div>
      </div>
    </form>

    <div class="contact-info">
      <div class="card card-pad" id="contact_right">
        <h2 class="mt-0">Contacts</h2>
        <ul class="info-list">
          <li><span class="ico"><?php echo icon('map-pin'); ?></span><div><small>Office</small><b>San Diego, USA</b></div></li>
          <li><span class="ico"><?php echo icon('phone'); ?></span><div><small>Telephone</small><a href="tel:+3545635600"><b>+354 563 5600</b></a></div></li>
          <li><span class="ico"><?php echo icon('mail'); ?></span><div><small>Email</small><a href="mailto:yourcompany@info.com"><b>yourcompany@info.com</b></a></div></li>
        </ul>
      </div>
      <div class="card map">
        <iframe title="Map of our location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=Itc+Permata+Hijau,+Kebayoran+Lama,+Indonesia&amp;ll=-6.221635,106.78456&amp;z=16&amp;t=m&amp;output=embed"></iframe>
        <p><a href="https://maps.google.com/maps?q=Itc+Permata+Hijau,+Kebayoran+Lama,+Indonesia&amp;ll=-6.221635,106.78456&amp;z=16" rel="noopener" target="_blank">Open larger map <?php echo icon('external'); ?></a></p>
      </div>
    </div>
  </div>
</section>
<?php page_end();
