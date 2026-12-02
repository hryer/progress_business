<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

if (isset($_SESSION['username'])) {
    redirect('index.php');
}

$errors = [
    'invalid' => 'Please fill in all required fields with valid values.',
    'taken' => 'That username is already taken, please choose another one.',
    'photo' => 'Please upload a photo (JPG, PNG, GIF or WEBP, max 2 MB).',
];
$error = isset($_GET['error'], $errors[$_GET['error']]) ? $_GET['error'] : null;
$old = $_SESSION['register_old'] ?? [];
unset($_SESSION['register_old']);
$v = fn ($k, $d = '') => e($old[$k] ?? $d);

page_start('Become a member', '', ['description' => 'Register as a Progress Business member.']);
?>
<div class="container auth-wrap">
  <form class="card card-pad auth-card wide form_regis" action="<?php echo e(url('process/register_submit.php')); ?>" method="post" enctype="multipart/form-data">
    <p class="eyebrow">Membership</p>
    <h1>Register member</h1>
    <p class="sub">Members can comment on news articles. It takes a minute and is free.</p>
    <?php if ($error) { alert('error', $errors[$error]); } ?>

    <div class="form-grid cols-2">
      <div class="field">
        <label for="reg-username">Username <span class="req" aria-hidden="true">*</span></label>
        <input id="reg-username" type="text" name="username" autocomplete="username" required maxlength="50" value="<?php echo $v('username'); ?>"<?php echo $error === 'taken' ? ' aria-invalid="true"' : ''; ?>>
      </div>
      <div class="field">
        <label for="reg-password">Password <span class="req" aria-hidden="true">*</span></label>
        <input id="reg-password" type="password" name="password" autocomplete="new-password" required>
      </div>
      <div class="field">
        <label for="reg-email">Email <span class="req" aria-hidden="true">*</span></label>
        <input id="reg-email" type="email" name="email" autocomplete="email" required value="<?php echo $v('email'); ?>">
      </div>
      <div class="field">
        <label for="reg-city">City <span class="req" aria-hidden="true">*</span></label>
        <input id="reg-city" type="text" name="city" autocomplete="address-level2" required value="<?php echo $v('city'); ?>">
      </div>
      <fieldset class="field span-2">
        <legend>Gender</legend>
        <div class="choice-row">
          <label class="choice"><input type="radio" name="gender" value="male"<?php echo ($old['gender'] ?? 'male') === 'male' ? ' checked' : ''; ?>> Male</label>
          <label class="choice"><input type="radio" name="gender" value="female"<?php echo ($old['gender'] ?? '') === 'female' ? ' checked' : ''; ?>> Female</label>
        </div>
      </fieldset>
      <div class="field span-2">
        <label for="reg-photo">Profile photo <span class="req" aria-hidden="true">*</span></label>
        <div class="file-drop">
          <span class="preview"><?php echo icon('user'); ?></span>
          <input id="reg-photo" type="file" name="photo_member" accept="image/jpeg,image/png,image/gif,image/webp" required aria-describedby="reg-photo-hint"<?php echo $error === 'photo' ? ' aria-invalid="true"' : ''; ?>>
        </div>
        <p class="hint" id="reg-photo-hint">JPG, PNG, GIF or WEBP, up to 2 MB. Shown next to your comments.</p>
      </div>
      <div class="field span-2">
        <label for="reg-address">Address</label>
        <textarea id="reg-address" name="address" autocomplete="street-address" rows="3"><?php echo $v('address'); ?></textarea>
      </div>
    </div>
    <div class="form-actions">
      <p class="hint mb-0"><span class="req">*</span> Required</p>
      <button class="btn btn-primary" type="submit"><?php echo icon('user-plus'); ?> Create account</button>
    </div>
    <p class="switch">Already a member? <a href="<?php echo e(url('login.php')); ?>">Log in</a></p>
  </form>
</div>
<?php page_end();
