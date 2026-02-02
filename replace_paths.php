<?php
$file = 'resources/views/page/index.blade.php';
$content = file_get_contents($file);

// Remplacer tous les src="img/ par src="{{url('asset/img/...
$content = str_replace('src="img/', 'src="{{url(\'asset/img/', $content);
// Fermer les balises correctement
$content = str_replace('"asset/img/', '"asset/img/', $content);

// Remplacer src="vendors/
$content = str_replace('src="vendors/', 'src="{{url(\'asset/vendors/', $content);

// Remplacer src="js/
$content = str_replace('src="js/', 'src="{{url(\'asset/js/', $content);

// Maintenant ajouter les fermetures }}" correctement
$pattern = '/src="{{url\(\'asset\/([^"]+)"/';
$replacement = 'src="{{url(\'asset/$1\')}}\"';
$content = preg_replace($pattern, $replacement, $content);

file_put_contents($file, $content);
echo "✓ Remplacements effectués!\n";
?>
