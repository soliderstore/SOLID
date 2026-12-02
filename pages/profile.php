<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<?php renderStorefrontHead('Minha conta | SØLID'); ?>
</head>
<body><main class="account-page"><div class="container"><div id="profile-content"></div></div></main><script src="<?= storefrontUrl('assets/js/form-format.js?v=storefront-shared-1') ?>"></script><script src="<?= storefrontUrl('assets/js/account.js?v=account-limits-1') ?>"></script><script src="<?= storefrontUrl('assets/js/address-lookup.js') ?>"></script><?php renderStorefrontScripts(); ?></body></html>
