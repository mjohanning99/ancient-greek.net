<?php
// Hand-drawn line-art icon set, drawn inline so the strokes can pick up the
// palette variables and adapt to dark mode. Three stroke tones per icon:
// i1 outline (terracotta), i2 accent (burnt sienna), i3 detail (tan).
function ag_icon($name) {
  $icons = [
    // temple with pediment: nav "Agora", legal pages' separator
    'temple' =>
      '<path class="i1" d="M3.5 9.5 12 4l8.5 5.5Z"/>' .
      '<path class="i2" d="M6 9.5v8M10 9.5v8M14 9.5v8M18 9.5v8"/>' .
      '<path class="i3" d="M6 17.5h12M4.5 20.5h15"/>',
    // letter: nav "Contact"
    'letter' =>
      '<rect class="i1" x="3.5" y="5.5" width="17" height="13" rx="1.5"/>' .
      '<path class="i2" d="m4.5 7.5 7.5 5.5 7.5-5.5"/>',
    // column: nav "About"
    'column' =>
      '<path class="i1" d="M6.5 3.5h11M5.5 6.5h13"/>' .
      '<path class="i2" d="M9.5 6.5v11M12 6.5v11M14.5 6.5v11"/>' .
      '<path class="i3" d="M7 17.5h10M5.5 20.5h13"/>',
    // kylix (stemmed cup): nav "Updates"
    'kylix' =>
      '<path class="i1" d="M4.5 8.5h15c0 4-3 7-7.5 7s-7.5-3-7.5-7Z"/>' .
      '<path class="i2" d="M12 15.5V19M8.5 20.5h7"/>' .
      '<path class="i3" d="M7.5 11.5h9"/>',
    // open book: nav "Current projects"
    'book' =>
      '<path class="i1" d="M12 6.8C10.2 5.4 7.8 4.8 4.5 4.8v13.4c3.3 0 5.7.6 7.5 2 1.8-1.4 4.2-2 7.5-2V4.8c-3.3 0-5.7.6-7.5 2Z"/>' .
      '<path class="i2" d="M12 6.8v13.4"/>' .
      '<path class="i3" d="M13.8 9.2c1.4-.4 2.6-.5 3.4-.5M13.8 12.2c1.4-.4 2.6-.5 3.4-.5"/>',
    // amphora: contact separator
    'amphora' =>
      '<path class="i1" d="M9 3.5c-.4 2.5-3 4-3.2 7.5-.2 4 2.7 7.5 6.2 7.8 3.5-.3 6.4-3.8 6.2-7.8-.2-3.5-2.8-5-3.2-7.5"/>' .
      '<path class="i2" d="M8 3.5h8M9 4.5C6.5 5 6.5 8 8.6 9.2M15 4.5c2.5.5 2.5 3.5.4 4.7"/>' .
      '<path class="i3" d="M10.2 18.8 9.8 21h4.4l-.4-2.2"/>',
    // hydria (water jar with lid): projects separator
    'hydria' =>
      '<path class="i1" d="M7 7c-1.5 2-1.5 6 .5 9 2 2.8 7 2.8 9 0 2-3 2-7 .5-9"/>' .
      '<path class="i2" d="M7.5 7h9M12 7V5m-1.4-.9h2.8"/>' .
      '<path class="i3" d="M5.9 9H3.7M18.1 9h2.2M9.5 18.6h5"/>',
    // grapes: about + vocab separators
    'grapes' =>
      '<circle class="i2" cx="10" cy="10" r="1.7"/><circle class="i2" cx="14" cy="10" r="1.7"/>' .
      '<circle class="i2" cx="8" cy="13.2" r="1.7"/><circle class="i2" cx="12" cy="13.6" r="1.7"/><circle class="i2" cx="16" cy="13.2" r="1.7"/>' .
      '<circle class="i2" cx="10" cy="16.8" r="1.7"/><circle class="i2" cx="14" cy="16.8" r="1.7"/>' .
      '<path class="i1" d="M12 8.3c0-1.8.6-3 1.6-3.9"/>' .
      '<path class="i3" d="M13.6 4.4c2-1.2 3.6-.8 4.4.4-1.4 1.8-3.2 1.6-4.4-.4Z"/>',
    // pot on a foot: about separator (pottery)
    'pottery' =>
      '<path class="i1" d="M7.5 5h9M8.5 5c-1 2.5-1.8 4.5-1 7.5.9 3 2.4 4.5 4.5 4.5s3.6-1.5 4.5-4.5c.8-3 0-5-1-7.5"/>' .
      '<path class="i3" d="M8.6 10c1.2.9 2.2-.9 3.4 0s2.2-.9 3.4 0"/>' .
      '<path class="i2" d="M10 17l-.3 2.5h4.6L14 17"/>',
    // krater with a wave line: audio separator
    'vessel' =>
      '<path class="i1" d="M6.5 6h11M7.5 6c-.5 3 .5 6 2.5 7.5V16h4v-2.5c2-1.5 3-4.5 2.5-7.5"/>' .
      '<path class="i3" d="M9.2 9.5c.9-.7 1.9.7 2.8 0s1.9.7 2.8 0"/>' .
      '<path class="i2" d="M8.8 18.5h6.4"/>',
    // shield: projects separator
    'shield' =>
      '<path class="i1" d="M12 3c3 1.5 5.5 2 7 2 0 6-1.5 12-7 16C6.5 17 5 11 5 5c1.5 0 4-.5 7-2Z"/>' .
      '<path class="i2" d="M12 7v9M8.5 10h7"/>',
    // mandolin: updates separators
    'mandolin' =>
      '<path class="i1" d="M10.5 11.5c3.3 0 5 2.5 4.8 5-.2 2.8-2.3 4.5-4.8 4.5s-4.6-1.7-4.8-4.5c-.2-2.5 1.5-5 4.8-5Z"/>' .
      '<path class="i2" d="M13.6 13.2 18.8 5.2l1.5-1.3"/>' .
      '<circle class="i3" cx="10.5" cy="16" r="1.3"/><path class="i3" d="M8.3 18.2h4.4"/>',
    // scroll: updates separators
    'scroll' =>
      '<path class="i1" d="M7 7h10M7 18h10"/>' .
      '<path class="i2" d="M7 7c-1.6 0-1.6 11 0 11M17 7c1.6 0 1.6 11 0 11"/>' .
      '<path class="i3" d="M9.5 10.5h5M9.5 13h5M9.5 15.5h3.5"/>',
    // lyre: links separator
    'lyre' =>
      '<path class="i1" d="M8 4C6 8 6 12 9 15.5M16 4c2 4 2 8-1 11.5"/>' .
      '<path class="i2" d="M7 8h10M9 20h6"/>' .
      '<path class="i3" d="M10 8v7.3M12 8v8M14 8v7.3"/>',
    // ankh with glyph marks: egyptian + contact/audio separators
    'hieroglyphs' =>
      '<path class="i1" d="M12 4c-2 0-2.5 2.6 0 4.6 2.5-2 2-4.6 0-4.6ZM12 8.6V20M8.5 11.2h7"/>' .
      '<path class="i3" d="M16 13.5h2.5M16 16.5h2.5"/>',
    // laurel wreath: books separators
    'laurel' =>
      '<path class="i1" d="M8.5 20C5.5 16 5.5 10 8.5 5.5M15.5 20c3-4 3-10 0-14.5"/>' .
      '<path class="i3" d="M8.5 17.5C7 17 6.2 16 6 15M8.5 14C7 13.5 6.2 12.5 6 11.5M8.5 10.5C7 10 6.2 9 6 8M15.5 17.5C17 17 17.8 16 18 15M15.5 14C17 13.5 17.8 12.5 18 11.5M15.5 10.5C17 10 17.8 9 18 8"/>' .
      '<path class="i2" d="M10.5 20h3"/>',
    // play button in a rounded screen: home page youtube link
    'youtube' =>
      '<rect class="i1" x="3.5" y="6" width="17" height="12" rx="3"/>' .
      '<path class="i2" d="M10.5 9.5l5 2.5-5 2.5Z"/>',
  ];
  // width/height attributes are the fallback for stale CSS caches; the
  // .icon CSS class overrides them per context.
  return '<svg class="ag-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
}