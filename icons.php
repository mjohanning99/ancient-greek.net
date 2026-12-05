<?php
// Hand-drawn line-art icon set, drawn inline so the strokes can pick up the
// palette variables and adapt to dark mode. Three stroke tones per icon:
// i1 outline (terracotta), i2 accent (burnt sienna), i3 detail (tan).
function ag_icon($name) {
  $icons = [
    // temple with pediment: nav "Agora", legal pages' separator
    'temple' =>
      '<path class="i1" d="M3.8 9.6 12 4.2l8.2 5.4Z"/>' .
      '<path class="i2" d="M6.7 10.8v6.6M10.2 10.8v6.6M13.8 10.8v6.6M17.3 10.8v6.6"/>' .
      '<path class="i3" d="M5.9 17.4h12.2M4.7 19.9h14.6"/>',
    // letter: nav "Contact"
    'letter' =>
      '<rect class="i1" x="3.2" y="5.6" width="17.6" height="12.8" rx="1.6"/>' .
      '<path class="i2" d="m4.4 7.2 7.6 5.7 7.6-5.7"/>',
    // column: nav "About"
    'column' =>
      '<path class="i1" d="M5.6 4h12.8M9.4 6.8c-.2 3.6-.2 7 .2 10.4M14.6 6.8c.2 3.6.2 7-.2 10.4"/>' .
      '<path class="i2" d="M7.2 6.8h9.6"/>' .
      '<path class="i3" d="M12 7.2v10M7.6 17.2h8.8M6.2 19.8h11.6"/>',
    // kylix (stemmed cup): nav "Updates"
    'kylix' =>
      '<path class="i1" d="M3.6 8h16.8M4.4 8c.4 3 3 5.4 7.6 5.4S18.8 11 19.2 8"/>' .
      '<path class="i2" d="M3.6 8.6H1.8M20.4 8.6h1.8M12 13.4v5.8M9.6 20.2c.8-1 4-1 4.8 0"/>' .
      '<path class="i3" d="M8.6 10.4h6.8"/>',
    // open book: nav "Current projects"
    'book' =>
      '<path class="i1" d="M12 6.6C10.1 5.1 7.6 4.6 4.2 4.6v13.2c3.4 0 5.9.5 7.8 2 1.9-1.5 4.4-2 7.8-2V4.6c-3.4 0-5.9.5-7.8 2Z"/>' .
      '<path class="i2" d="M12 6.6v13.2"/>' .
      '<path class="i3" d="M13.9 9.4c1.1-.3 2.2-.4 3.3-.4M13.9 12.2c1.1-.3 2.2-.4 3.3-.4M6.8 9c1.1 0 2.2.1 3.3.4M6.8 11.8c1.1 0 2.2.1 3.3.4"/>',
    // amphora: contact separator
    'amphora' =>
      '<path class="i1" d="M9.4 3.6c0 2-.5 3.1-1.5 4.1-1.7 1.6-2.5 3.6-2.5 5.7 0 3.8 2.8 6.4 6.6 6.4s6.6-2.6 6.6-6.4c0-2.1-.8-4.1-2.5-5.7-1-1-1.5-2.1-1.5-4.1"/>' .
      '<path class="i2" d="M8.2 3.6h7.6M9.2 5c-2.4.6-3 3-1 4.6M14.8 5c2.4.6 3 3 1 4.6"/>' .
      '<path class="i3" d="m10.5 19.8-.4 1.6h3.8l-.4-1.6"/>',
    // hydria (water jar with lid): projects separator
    'hydria' =>
      '<path class="i1" d="M7.8 7.4c-2 1.8-2.9 4.3-2.5 6.7.5 3.2 3.2 5.4 6.7 5.4s6.2-2.2 6.7-5.4c.4-2.4-.5-4.9-2.5-6.7"/>' .
      '<path class="i2" d="M7.2 7.4h9.6M9.6 7.2c.6-1.6 4.2-1.6 4.8 0"/>' .
      '<path class="i3" d="M5.8 10.2c-1.6 0-1.6 2.6.2 2.6M18.2 10.2c1.6 0 1.6 2.6-.2 2.6M9.2 15.8h5.6"/>',
    // grapes: about + vocab separators
    'grapes' =>
      '<circle class="i2" cx="7.5" cy="9.8" r="1.5"/><circle class="i2" cx="10.5" cy="9.8" r="1.5"/><circle class="i2" cx="13.5" cy="9.8" r="1.5"/><circle class="i2" cx="16.5" cy="9.8" r="1.5"/>' .
      '<circle class="i2" cx="9" cy="12.5" r="1.5"/><circle class="i2" cx="12" cy="12.5" r="1.5"/><circle class="i2" cx="15" cy="12.5" r="1.5"/>' .
      '<circle class="i2" cx="10.5" cy="15.2" r="1.5"/><circle class="i2" cx="13.5" cy="15.2" r="1.5"/>' .
      '<circle class="i2" cx="12" cy="17.9" r="1.5"/>' .
      '<path class="i1" d="M12 8.3c0-1.4.6-2.5 1.5-3.4"/>' .
      '<path class="i3" d="M13.3 5c.8-1.8 2.8-2.3 4.4-1.4-.6 1.8-2.6 2.4-4.4 1.4Z"/>',
    // pot on a foot: about separator (pottery)
    'pottery' =>
      '<path class="i1" d="M7.2 5.2h9.6M8.2 5.2c-1 2-1.6 3.8-1.6 5.8 0 3.6 2.4 6 5.4 6s5.4-2.4 5.4-6c0-2-.6-3.8-1.6-5.8"/>' .
      '<path class="i3" d="M8.8 10.6c.9-.7 1.9.7 2.8 0s1.9.7 2.8 0"/>' .
      '<path class="i2" d="m10.2 17-.4 2.8h4.4L13.8 17"/>',
    // krater with a wave line: audio separator
    'vessel' =>
      '<path class="i1" d="M5.8 5.8h12.4M6.8 5.8c.2 4.2 2 7.2 5.2 7.2s5-3 5.2-7.2"/>' .
      '<path class="i2" d="M12 13v4.2M8.8 19.8c.6-1.6 1.8-2.6 3.2-2.6s2.6 1 3.2 2.6"/>' .
      '<path class="i3" d="M9 8.8c.9-.7 1.9.7 2.8 0s1.9.7 2.8 0"/>',
    // shield: projects separator
    'shield' =>
      '<path class="i1" d="M12 3.4c2.6 1.3 4.8 1.8 6.7 1.9 0 5.7-1.6 11.3-6.7 14.9C6.9 16.6 5.3 11 5.3 5.3c1.9-.1 4.1-.6 6.7-1.9Z"/>' .
      '<path class="i2" d="M12 7.6v8.2M8.9 10.8h6.2"/>',
    // mandolin: updates separators
    'mandolin' =>
      '<path class="i1" d="M9.8 11.3c3.1 0 5.2 2.2 5.2 5s-2.2 4.7-5.2 4.7-5.2-1.9-5.2-4.7 2.1-5 5.2-5Z"/>' .
      '<path class="i2" d="m13.2 12.9 6.7-7.5M19.2 4.6l1.4 1.6"/>' .
      '<path class="i3" d="m14.4 10.7.9.8M15.7 9.2l.9.8"/><circle cx="9.8" cy="16.2" r="1.4"/><path d="M8 18.8h3.6"/>',
    // scroll: updates separators
    'scroll' =>
      '<path class="i1" d="M7.2 5.4h9.6c2.1 0 2.1 13.2 0 13.2H7.2c-2.1 0-2.1-13.2 0-13.2Z"/>' .
      '<path class="i2" d="M7.2 5.4c-1 0-1 2.4 0 2.4M16.8 5.4c1 0 1 2.4 0 2.4"/>' .
      '<path class="i3" d="M9.6 10h4.8M9.6 12.6h4.8M9.6 15.2h3.2"/>',
    // lyre: links separator
    'lyre' =>
      '<path class="i1" d="M8.6 19C6.4 14 6.8 8.6 9.6 4.4M15.4 19c2.2-5 1.8-10.4-1-14.6"/>' .
      '<path class="i2" d="M8.6 8.8h6.8M8.6 19h6.8"/>' .
      '<path class="i3" d="M10.3 8.8v10.2M12 8.8v10.2M13.7 8.8v10.2"/>',
    // ankh with glyph marks: egyptian + contact/audio separators
    'hieroglyphs' =>
      '<path class="i1" d="M12 3.6c-2.3 0-2.9 3.2 0 5.3 2.9-2.1 2.3-5.3 0-5.3ZM12 8.9v11.5M8.5 11.4h7"/>' .
      '<path class="i3" d="M15.6 14h2.7M15.6 17h2.7"/>',
    // laurel wreath: books separators
    'laurel' =>
      '<path class="i1" d="M9.2 19.6C5.8 15.6 5.8 9.4 9.2 5M14.8 19.6c3.4-4 3.4-10.2 0-14.6"/>' .
      '<path class="i3" d="M8.8 17c-1.2-.8-1.8-2-1.7-3.2M7.9 13.4c-1-.8-1.4-2-1.2-3.2M7.6 9.8c-.7-.9-.8-1.9-.4-2.9M15.2 17c1.2-.8 1.8-2 1.7-3.2M16.1 13.4c1-.8 1.4-2 1.2-3.2M16.4 9.8c.7-.9.8-1.9.4-2.9"/>' .
      '<path class="i2" d="M10.7 19.7h2.6"/>',
    // play button in a rounded screen: home page youtube link
    'youtube' =>
      '<rect class="i1" x="3.4" y="5.8" width="17.2" height="12.4" rx="3.2"/>' .
      '<path class="i2" d="M10.2 9.2l5.4 2.8-5.4 2.8Z"/>',
  ];
  // width/height attributes are the fallback for stale CSS caches; the
  // .icon CSS class overrides them per context.
  return '<svg class="ag-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
}