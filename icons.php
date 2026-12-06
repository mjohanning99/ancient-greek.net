<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // an include, not a page
// Nav icons from Iconoir (regular, 24x24, MIT licence, https://iconoir.com),
// inlined as stroke paths so they pick up the link colour via currentColor.
function ag_icon($name) {
  $icons = [
    // shop awning: nav "Agora" (the marketplace)
    'shop' =>
      '<path d="M3 10V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V10" stroke="currentColor" stroke-width="1.5"/>' .
        '<path d="M14.8333 21V15C14.8333 13.8954 13.9379 13 12.8333 13H10.8333C9.72874 13 8.83331 13.8954 8.83331 15V21" stroke="currentColor" stroke-miterlimit="16"/>' .
        '<path d="M21.8183 9.36418L20.1243 3.43517C20.0507 3.17759 19.8153 3 19.5474 3H15.5L15.9753 8.70377C15.9909 8.89043 16.0923 9.05904 16.2532 9.15495C16.6425 9.38698 17.4052 9.81699 18 10C19.0158 10.3125 20.5008 10.1998 21.3465 10.0958C21.6982 10.0526 21.9157 9.7049 21.8183 9.36418Z" stroke="currentColor" stroke-width="1.5"/>' .
        '<path d="M14 10C14.5675 9.82538 15.2879 9.42589 15.6909 9.18807C15.8828 9.07486 15.9884 8.86103 15.9699 8.63904L15.5 3H8.5L8.03008 8.63904C8.01158 8.86103 8.11723 9.07486 8.30906 9.18807C8.71207 9.42589 9.4325 9.82538 10 10C11.493 10.4594 12.507 10.4594 14 10Z" stroke="currentColor" stroke-width="1.5"/>' .
        '<path d="M3.87567 3.43517L2.18166 9.36418C2.08431 9.7049 2.3018 10.0526 2.6535 10.0958C3.49916 10.1998 4.98424 10.3125 6 10C6.59477 9.81699 7.35751 9.38698 7.74678 9.15495C7.90767 9.05904 8.00913 8.89043 8.02469 8.70377L8.5 3H4.45258C4.18469 3 3.94926 3.17759 3.87567 3.43517Z" stroke="currentColor" stroke-width="1.5"/>',
    // envelope: nav "Contact"
    'mail' =>
      '<path d="M7 9L12 12.5L17 9" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M2 17V7C2 5.89543 2.89543 5 4 5H20C21.1046 5 22 5.89543 22 7V17C22 18.1046 21.1046 19 20 19H4C2.89543 19 2 18.1046 2 17Z" stroke="currentColor" stroke-width="1.5"/>',
    // circled i: nav "About"
    'info-circle' =>
      '<path d="M12 11.5V16.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M12 7.51L12.01 7.49889" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
    // clock with arrow: nav "Updates"
    'clock-rotate-right' =>
      '<path d="M12 6L12 12L18 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M21.8883 10.5C21.1645 5.68874 17.013 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C16.1006 22 19.6248 19.5318 21.1679 16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M17 16H21.4C21.7314 16 22 16.2686 22 16.6V21" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
    // The four glyphs below are drawn in the same 24x24, 1.5-stroke style
    // but are not part of the Iconoir set: homepage door cards.
    // open book: door "Translations"
    'book-open' =>
      '<path d="M12 6.5C10.5 5 8 4.5 4 4.5V18.5C8 18.5 10.5 19 12 20.5C13.5 19 16 18.5 20 18.5V4.5C16 4.5 13.5 5 12 6.5Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M12 6.5V20.5" stroke="currentColor" stroke-linecap="round"/>',
    // books standing on a shelf: door "My physical shelf"
    'books' =>
      '<path d="M4 20H20" stroke="currentColor" stroke-linecap="round"/>' .
        '<path d="M6 20V6H9.5V20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M11.5 20V6H15V20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M17 20V9H20V20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
    // cloud: door "My virtual shelf"
    'cloud' =>
      '<path d="M6.5 18.5a4.5 4.5 0 0 1-.42-8.98 6 6 0 0 1 11.7-1.02A4.5 4.5 0 0 1 17.5 18.5h-11Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
    // Greek temple columns: door "The Presbyterium"
    'columns' =>
      '<path d="M3.5 8.5L12 3.5L20.5 8.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M7 8.5V18.5" stroke="currentColor" stroke-linecap="round"/>' .
        '<path d="M12 8.5V18.5" stroke="currentColor" stroke-linecap="round"/>' .
        '<path d="M17 8.5V18.5" stroke="currentColor" stroke-linecap="round"/>' .
        '<path d="M4.5 18.5H19.5" stroke="currentColor" stroke-linecap="round"/>',
    // crossed wrench and screwdriver: nav "Current projects"
    'tools' =>
      '<path d="M10.0503 10.6066L2.97923 17.6777C2.19818 18.4587 2.19818 19.7251 2.97923 20.5061V20.5061C3.76027 21.2872 5.0266 21.2872 5.80765 20.5061L12.8787 13.4351" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M17.1927 13.7994L21.071 17.6777C21.8521 18.4587 21.8521 19.7251 21.071 20.5061V20.5061C20.29 21.2872 19.0236 21.2872 18.2426 20.5061L12.0341 14.2977" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M6.73267 5.90381L4.61135 6.61092L2.49003 3.07539L3.90424 1.66117L7.43978 3.78249L6.73267 5.90381ZM6.73267 5.90381L9.5629 8.73404" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<path d="M10.0503 10.6066C9.2065 8.45359 9.37147 5.62861 11.111 3.8891C12.8505 2.14958 16.0607 1.76778 17.8285 2.82844L14.7878 5.86911L14.5052 8.98015L17.6162 8.69754L20.6569 5.65686C21.7176 7.42463 21.3358 10.6349 19.5963 12.3744C17.8567 14.1139 15.0318 14.2789 12.8788 13.435" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>',
  ];
  // width/height are the fallback for stale CSS caches; the .ag-icon CSS
  // class overrides them per context.
  return '<svg class="ag-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
}
