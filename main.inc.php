<?php
/*
Plugin Name: Multiple Views
Version: auto
Description: Displays different views on the page of the photo
Plugin URI: https://piwigo.org/ext/extension_view.php?eid=
Author: plg
Author URI: https://piwigo.org
*/

if (!defined('PHPWG_ROOT_PATH'))
{
  die('Hacking attempt!');
}

// +-----------------------------------------------------------------------+
// | Define plugin constants                                               |
// +-----------------------------------------------------------------------+

defined('MVIEWS_ID') or define('MVIEWS_ID', basename(dirname(__FILE__)));
define('MVIEWS_PATH' , PHPWG_PLUGINS_PATH.basename(dirname(__FILE__)).'/');

add_event_handler('loc_end_picture', 'mviews_picture');
function mviews_picture()
{
  global $conf, $template, $user, $picture;

  // echo '<pre>'; print_r($picture['current']); echo '</pre>';

  // is there an album with the name "mviews#<image_id>" ? If yes, all associated photos are views
  $query = '
SELECT
    id
  FROM '.CATEGORIES_TABLE.'
  WHERE name = \'mviews#'.$picture['current']['id'].'\'
;';
  $views_albums = query2array($query);
  // echo '<pre>'; print_r($views_albums); echo '</pre>';

  if (count($views_albums) > 0)
  {
    // we only take the first matching album
    $query = '
SELECT
    id,
    file,
    name,
    representative_ext,
    path
  FROM '.IMAGES_TABLE.'
  WHERE id = '.$picture['current']['id'].'

UNION

SELECT
    id,
    file,
    name,
    representative_ext,
    path
  FROM '.IMAGES_TABLE.'
    JOIN '.IMAGE_CATEGORY_TABLE.' ON image_id = id
  WHERE category_id = '.$views_albums[0]['id'].'
    AND image_id != '.$picture['current']['id'].'
;';
    $views = query2array($query);

    foreach ($views as $idx => $view)
    {
      $src_image = new SrcImage($view);
      $derivatives = DerivativeImage::get_all($src_image);

      foreach ($derivatives as $size => $derivative)
      {
        $views[$idx]['sizes'][$size] = $derivative->get_url();
      }

      $views[$idx]['src'] = $views[$idx]['sizes'][IMG_SQUARE];
    }

    // echo '<pre>'; print_r($views); echo '</pre>';
    $template->set_prefilter('picture', 'mviews_picture_prefilter');
    $template->set_filename('mviews', realpath(MVIEWS_PATH.'picture.tpl'));
    $template->assign('views', $views);
    $template->assign_var_from_handle('MVIEWS_CONTENT', 'mviews');
  }
}

function mviews_picture_prefilter($content)
{
  $search = '{$ELEMENT_CONTENT}';
  $replace = $search.'{$MVIEWS_CONTENT}';
  return str_replace($search, $replace, $content);
}

?>