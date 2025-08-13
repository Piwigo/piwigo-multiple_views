{combine_script id='mviews_picture' load='footer' require='jquery' path='plugins/multiple_views/picture.js'}

{if isset($views)}
<div class="views">
  {foreach from=$views item=view}
  <img class="icon-assimilated-image" src="{$view.src}" data-sizes='{json_encode($view.sizes)}' style="cursor:pointer">
  {/foreach}
</div>
{/if}