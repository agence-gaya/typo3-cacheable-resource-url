<?php
$extensionClassesPath = t3lib_extMgm::extPath('cacheable_resource_url') . 'Classes/';
$namespace = 'Tx_CacheableResourceUrl_';

return array(
	$namespace . 'Hooks_Tsfe' => $extensionClassesPath . 'Hooks/Tsfe.php',
	$namespace . 'Hooks_Tcemain' => $extensionClassesPath . 'Hooks/Tcemain.php',
);
?>
