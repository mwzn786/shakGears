<?php
declare(strict_types=1);

function sg_kit_patterns(string $clipId, string $path, string $face): void
{
    $fade = 'kit-fade-' . $face . '-' . $clipId;
    ?>
    <clipPath id="<?= sg_h($clipId) ?>"><path d="<?= sg_h($path) ?>"></path></clipPath>
    <linearGradient id="<?= sg_h($fade) ?>" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="var(--kit-body, #10243f)"></stop>
      <stop offset="1" stop-color="var(--kit-trim, #e10613)"></stop>
    </linearGradient>
    <g class="kit-patterns" clip-path="url(#<?= sg_h($clipId) ?>)">
      <g class="pattern pattern-hoops">
        <rect x="0" y="108" width="240" height="34" class="kit-trim-fill"></rect>
        <rect x="0" y="176" width="240" height="34" class="kit-trim-fill"></rect>
      </g>
      <g class="pattern pattern-stripe">
        <rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect>
      </g>
      <g class="pattern pattern-panels">
        <rect x="68" y="0" width="22" height="300" class="kit-trim-fill"></rect>
        <rect x="150" y="0" width="22" height="300" class="kit-trim-fill"></rect>
      </g>
      <g class="pattern pattern-fade">
        <rect x="0" y="0" width="240" height="300" fill="url(#<?= sg_h($fade) ?>)"></rect>
      </g>
      <g class="pattern pattern-contrast">
        <rect x="0" y="40" width="78" height="90" class="kit-trim-fill"></rect>
        <rect x="162" y="40" width="78" height="90" class="kit-trim-fill"></rect>
      </g>
    </g>
    <?php
}

function sg_kit_top(string $face): void
{
    $shade = 'kit-shade-' . $face;
    $paths = [
        'jersey' => 'M78 52 L108 30 H132 L162 52 L196 78 L176 108 L160 96 V248 H80 V96 L64 108 L44 78 Z',
        'tank' => 'M64 52 L98 28 H142 L176 52 L188 90 C180 112 166 124 158 134 V256 H82 V134 C74 124 60 112 52 90 Z',
        'cricket' => 'M76 54 L106 32 H134 L164 54 L196 78 L176 106 L160 94 V256 H80 V94 L64 106 L44 78 Z',
        'baseball' => 'M74 56 L104 34 H136 L166 56 L196 80 L176 108 L160 96 V236 H80 V96 L64 108 L44 80 Z',
        'jacket' => 'M70 58 L104 34 H136 L170 58 L206 78 L194 168 L170 158 V262 H70 V158 L46 168 L34 78 Z',
        'hoodie' => 'M86 74 C86 38 102 20 120 20 C138 20 154 38 154 74 L200 98 L186 176 L162 164 V260 H78 V164 L54 176 L40 98 Z',
        'polo' => 'M76 54 L106 34 H134 L164 54 L196 80 L176 108 L160 96 V248 H80 V96 L64 108 L44 80 Z',
    ];
    ?>
    <svg class="kit-svg kit-top-art" viewBox="0 0 240 300" aria-hidden="true">
      <defs>
        <linearGradient id="<?= sg_h($shade) ?>" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#000" stop-opacity="0.22"></stop>
          <stop offset="0.42" stop-color="#fff" stop-opacity="0.16"></stop>
          <stop offset="1" stop-color="#000" stop-opacity="0.26"></stop>
        </linearGradient>
        <?php sg_kit_patterns('clip-jersey-' . $face, $paths['jersey'], $face); ?>
        <?php sg_kit_patterns('clip-tank-' . $face, $paths['tank'], $face); ?>
        <?php sg_kit_patterns('clip-cricket-' . $face, $paths['cricket'], $face); ?>
        <?php sg_kit_patterns('clip-baseball-' . $face, $paths['baseball'], $face); ?>
        <?php sg_kit_patterns('clip-jacket-' . $face, $paths['jacket'], $face); ?>
        <?php sg_kit_patterns('clip-hoodie-' . $face, $paths['hoodie'], $face); ?>
        <?php sg_kit_patterns('clip-polo-' . $face, $paths['polo'], $face); ?>
      </defs>
      <g class="art art-jersey">
        <path class="kit-fill" d="<?= sg_h($paths['jersey']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-jersey-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="108" width="240" height="34" class="kit-trim-fill"></rect><rect x="0" y="176" width="240" height="34" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="68" y="0" width="22" height="300" class="kit-trim-fill"></rect><rect x="150" y="0" width="22" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-jersey-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M78 52 L44 78 L64 108 L84 74 Z"></path><path class="kit-trim-fill" d="M162 52 L196 78 L176 108 L156 74 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['jersey']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M108 30 H132 L124 52 H116 Z"></path>
        <path class="kit-trim-fill" d="M78 52 L60 64 L70 84 L84 74 Z"></path>
        <path class="kit-trim-fill" d="M162 52 L180 64 L170 84 L156 74 Z"></path>
      </g>
      <g class="art art-tank">
        <path class="kit-fill" d="<?= sg_h($paths['tank']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-tank-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="118" width="240" height="32" class="kit-trim-fill"></rect><rect x="0" y="178" width="240" height="32" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="78" y="0" width="20" height="300" class="kit-trim-fill"></rect><rect x="142" y="0" width="20" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-tank-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M64 52 L52 90 L82 134 L92 78 Z"></path><path class="kit-trim-fill" d="M176 52 L188 90 L158 134 L148 78 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['tank']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M98 28 H142 L132 58 H108 Z"></path>
        <path class="kit-trim-stroke" d="M66 54 C76 86 84 112 88 130"></path>
        <path class="kit-trim-stroke" d="M174 54 C164 86 156 112 152 130"></path>
      </g>
      <g class="art art-cricket">
        <path class="kit-fill" d="<?= sg_h($paths['cricket']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-cricket-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="112" width="240" height="32" class="kit-trim-fill"></rect><rect x="0" y="178" width="240" height="32" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="70" y="0" width="20" height="300" class="kit-trim-fill"></rect><rect x="150" y="0" width="20" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-cricket-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M76 54 L44 78 L64 106 L82 74 Z"></path><path class="kit-trim-fill" d="M164 54 L196 78 L176 106 L158 74 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['cricket']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M104 32 H136 L128 58 H112 Z"></path>
        <path class="kit-trim-fill" d="M76 54 L58 66 L68 84 L82 74 Z"></path>
        <path class="kit-trim-fill" d="M164 54 L182 66 L172 84 L158 74 Z"></path>
        <path class="kit-trim-stroke" d="M120 58 V96"></path>
      </g>
      <g class="art art-baseball">
        <path class="kit-fill" d="<?= sg_h($paths['baseball']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-baseball-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="112" width="240" height="30" class="kit-trim-fill"></rect><rect x="0" y="172" width="240" height="30" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="70" y="0" width="20" height="300" class="kit-trim-fill"></rect><rect x="150" y="0" width="20" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-baseball-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M74 56 L44 80 L64 108 L80 76 Z"></path><path class="kit-trim-fill" d="M166 56 L196 80 L176 108 L160 76 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['baseball']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M102 34 H138 L128 56 H112 Z"></path>
        <path class="kit-trim-stroke" d="M120 56 V168"></path>
        <circle class="kit-trim-fill" cx="120" cy="84" r="3.4"></circle>
        <circle class="kit-trim-fill" cx="120" cy="108" r="3.4"></circle>
        <circle class="kit-trim-fill" cx="120" cy="132" r="3.4"></circle>
        <circle class="kit-trim-fill" cx="120" cy="156" r="3.4"></circle>
      </g>
      <g class="art art-jacket">
        <path class="kit-fill" d="<?= sg_h($paths['jacket']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-jacket-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="118" width="240" height="32" class="kit-trim-fill"></rect><rect x="0" y="184" width="240" height="28" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="64" y="0" width="20" height="300" class="kit-trim-fill"></rect><rect x="156" y="0" width="20" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-jacket-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M70 58 L34 78 L46 168 L70 158 Z"></path><path class="kit-trim-fill" d="M170 58 L206 78 L194 168 L170 158 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['jacket']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M104 34 H136 L128 58 H112 Z"></path>
        <path class="kit-trim-stroke" d="M120 58 V210"></path>
        <path class="kit-trim-fill" d="M82 214 H108 V232 H82 Z"></path>
        <path class="kit-trim-fill" d="M132 214 H158 V232 H132 Z"></path>
      </g>
      <g class="art art-hoodie">
        <path class="kit-fill" d="<?= sg_h($paths['hoodie']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-hoodie-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="124" width="240" height="30" class="kit-trim-fill"></rect><rect x="0" y="176" width="240" height="24" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="72" y="0" width="18" height="300" class="kit-trim-fill"></rect><rect x="150" y="0" width="18" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-hoodie-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M86 74 L40 98 L54 176 L78 164 Z"></path><path class="kit-trim-fill" d="M154 74 L200 98 L186 176 L162 164 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['hoodie']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M98 70 C102 46 110 36 120 36 C130 36 138 46 142 70 C136 84 128 90 120 90 C112 90 104 84 98 70 Z"></path>
        <path class="kit-pocket" d="M94 198 H146 V226 C146 236 134 242 120 242 C106 242 94 236 94 226 Z"></path>
        <path class="kit-trim-stroke" d="M106 76 C110 94 114 102 120 102 C126 102 130 94 134 76"></path>
      </g>
      <g class="art art-polo">
        <path class="kit-fill" d="<?= sg_h($paths['polo']) ?>"></path>
        <g class="kit-patterns" clip-path="url(#clip-polo-<?= sg_h($face) ?>)">
          <g class="pattern pattern-hoops"><rect x="0" y="112" width="240" height="32" class="kit-trim-fill"></rect><rect x="0" y="176" width="240" height="32" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-stripe"><rect x="104" y="0" width="32" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-panels"><rect x="70" y="0" width="20" height="300" class="kit-trim-fill"></rect><rect x="150" y="0" width="20" height="300" class="kit-trim-fill"></rect></g>
          <g class="pattern pattern-fade"><rect x="0" y="0" width="240" height="300" fill="url(#kit-fade-<?= sg_h($face) ?>-clip-polo-<?= sg_h($face) ?>)"></rect></g>
          <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="M76 54 L44 80 L64 108 L82 76 Z"></path><path class="kit-trim-fill" d="M164 54 L196 80 L176 108 L158 76 Z"></path></g>
        </g>
        <path class="kit-shade" d="<?= sg_h($paths['polo']) ?>" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M96 34 L112 48 L120 36 L128 48 L144 34 L136 62 H104 Z"></path>
        <path class="kit-trim-stroke" d="M120 62 V98"></path>
        <path class="kit-trim-fill" d="M76 54 L58 68 L68 86 L82 76 Z"></path>
        <path class="kit-trim-fill" d="M164 54 L182 68 L172 86 L158 76 Z"></path>
      </g>
    </svg>
    <?php
}

function sg_kit_side_top(): void
{
    $tops = [
        'jersey' => [
            'body' => 'M104 86 C112 60 134 48 160 52 C184 56 200 78 204 106 L210 246 C208 258 190 266 164 268 C132 270 108 260 98 244 L92 132 C90 108 94 94 104 86 Z',
            'sleeve' => 'M102 92 C74 84 48 102 46 130 C44 154 62 172 86 166 C100 162 108 146 110 128 L114 104 Z',
            'panel' => 'M128 60 C136 56 144 58 150 66 L154 252 C146 258 136 258 128 252 Z',
            'collar' => 'M126 54 C138 40 162 42 174 58 C162 68 142 70 130 62 Z',
        ],
        'tank' => [
            'body' => 'M92 58 C112 36 150 34 176 56 C198 78 208 112 206 146 L198 270 C160 288 118 282 94 258 L86 132 Z',
            'sleeve' => '',
            'panel' => 'M124 52 C134 48 146 52 152 62 L146 266 C136 270 126 268 118 262 Z',
            'collar' => 'M118 44 C134 30 158 34 170 54 C156 64 138 64 124 56 Z',
        ],
        'cricket' => [
            'body' => 'M76 72 C94 44 128 36 160 50 C188 64 208 98 212 136 L206 276 C168 294 116 290 84 268 L72 142 Z',
            'sleeve' => 'M76 80 C50 88 32 114 38 146 C44 170 68 178 90 164 L102 114 Z',
            'panel' => 'M116 60 C126 56 138 58 146 66 L140 276 C130 280 120 278 112 272 Z',
            'collar' => 'M110 48 C126 32 154 36 168 56 C156 68 134 70 118 62 Z',
        ],
        'baseball' => [
            'body' => 'M80 74 C98 46 130 38 160 52 C186 66 204 98 208 132 L202 250 C166 268 118 264 88 244 L76 140 Z',
            'sleeve' => 'M80 82 C54 90 36 114 42 144 C48 166 70 174 92 160 L104 116 Z',
            'panel' => 'M120 62 C130 58 142 60 150 68 L144 250 C134 254 124 252 116 246 Z',
            'collar' => 'M114 50 C130 34 156 38 170 58 C158 70 136 72 122 64 Z',
        ],
        'jacket' => [
            'body' => 'M74 78 C92 48 128 38 162 54 C192 70 212 106 214 146 L206 286 C166 304 112 300 80 276 L68 150 Z',
            'sleeve' => 'M74 88 C46 98 28 128 36 164 C44 192 72 200 96 182 L108 124 Z',
            'panel' => 'M116 64 C128 60 140 64 148 74 L140 284 C128 288 118 286 110 278 Z',
            'collar' => 'M108 50 C126 32 156 36 172 58 C158 72 134 74 116 64 Z',
        ],
        'hoodie' => [
            'body' => 'M86 92 C96 48 128 28 160 46 C192 64 210 104 212 146 L204 278 C164 296 116 292 88 268 L76 150 Z',
            'sleeve' => 'M86 104 C56 114 38 142 46 174 C54 198 80 206 102 188 L112 136 Z',
            'panel' => 'M124 78 C134 74 146 78 154 88 L146 276 C136 280 126 278 118 270 Z',
            'collar' => 'M108 70 C104 36 132 18 158 34 C176 46 176 74 160 88 C142 78 124 78 108 70 Z',
        ],
        'polo' => [
            'body' => 'M78 72 C96 44 128 36 158 50 C186 64 206 98 210 134 L204 266 C168 284 118 282 86 260 L74 140 Z',
            'sleeve' => 'M78 80 C52 88 34 114 40 144 C46 168 70 176 92 162 L104 114 Z',
            'panel' => 'M118 60 C128 56 140 58 148 66 L142 266 C132 270 122 268 114 262 Z',
            'collar' => 'M108 44 L128 58 L142 42 L158 60 L150 74 L118 70 Z',
        ],
    ];
    ?>
    <svg class="kit-svg kit-top-art kit-side-art" viewBox="0 0 240 300" aria-hidden="true">
      <defs>
        <linearGradient id="kit-side-shade" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#000" stop-opacity="0.28"></stop>
          <stop offset="0.38" stop-color="#fff" stop-opacity="0.2"></stop>
          <stop offset="1" stop-color="#000" stop-opacity="0.34"></stop>
        </linearGradient>
      </defs>
      <?php foreach ($tops as $kind => $shape): ?>
        <g class="art art-<?= sg_h($kind === 'jersey' ? 'jersey' : ($kind === 'tank' ? 'tank' : ($kind === 'jacket' ? 'jacket' : $kind))) ?>">
          <?php if ($shape['sleeve'] !== ''): ?>
            <path class="kit-fill" d="<?= sg_h($shape['sleeve']) ?>"></path>
            <path class="kit-shade" d="<?= sg_h($shape['sleeve']) ?>" fill="url(#kit-side-shade)"></path>
            <path class="kit-trim-fill" d="M46 132 C58 148 76 154 92 146 L88 160 C70 170 50 162 42 146 Z"></path>
          <?php endif; ?>
          <path class="kit-fill" d="<?= sg_h($shape['body']) ?>"></path>
          <clipPath id="clip-side-<?= sg_h($kind) ?>"><path d="<?= sg_h($shape['body']) ?>"></path></clipPath>
          <g class="kit-patterns" clip-path="url(#clip-side-<?= sg_h($kind) ?>)">
            <g class="pattern pattern-hoops"><rect x="0" y="118" width="240" height="28" class="kit-trim-fill"></rect><rect x="0" y="176" width="240" height="28" class="kit-trim-fill"></rect></g>
            <g class="pattern pattern-stripe"><rect x="128" y="0" width="28" height="300" class="kit-trim-fill"></rect></g>
            <g class="pattern pattern-panels"><rect x="108" y="0" width="16" height="300" class="kit-trim-fill"></rect><rect x="168" y="0" width="16" height="300" class="kit-trim-fill"></rect></g>
            <g class="pattern pattern-fade"><rect x="0" y="40" width="240" height="240" class="kit-trim-fill" opacity="0.55"></rect></g>
            <g class="pattern pattern-contrast"><path class="kit-trim-fill" d="<?= sg_h($shape['sleeve'] !== '' ? $shape['sleeve'] : $shape['panel']) ?>"></path></g>
          </g>
          <path class="kit-panel" d="<?= sg_h($shape['panel']) ?>"></path>
          <path class="kit-shade" d="<?= sg_h($shape['body']) ?>" fill="url(#kit-side-shade)"></path>
          <path class="kit-fold" d="M150 96 C162 130 158 180 148 230"></path>
          <path class="kit-fold" d="M176 110 C184 150 180 196 170 242"></path>
          <path class="kit-collar-fill" d="<?= sg_h($shape['collar']) ?>"></path>
          <ellipse class="kit-neck" cx="148" cy="58" rx="16" ry="8"></ellipse>
        </g>
      <?php endforeach; ?>
    </svg>
    <?php
}

function sg_kit_side_bottom(): void
{
    ?>
    <svg class="kit-svg kit-bottom-art kit-side-art" viewBox="0 0 240 220" aria-hidden="true">
      <defs>
        <linearGradient id="kit-side-bottom-shade" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#000" stop-opacity="0.24"></stop>
          <stop offset="0.45" stop-color="#fff" stop-opacity="0.14"></stop>
          <stop offset="1" stop-color="#000" stop-opacity="0.3"></stop>
        </linearGradient>
      </defs>
      <g class="art art-shorts">
        <path class="kit-bottom-fill" d="M108 20 H168 C182 28 188 48 184 68 L176 126 H136 L126 78 L118 126 H92 L100 48 Z"></path>
        <path class="kit-shade" d="M108 20 H168 C182 28 188 48 184 68 L176 126 H136 L126 78 L118 126 H92 L100 48 Z" fill="url(#kit-side-bottom-shade)"></path>
        <path class="kit-collar-fill" d="M108 20 H168 C176 24 180 30 180 36 H104 Z"></path>
        <path class="kit-trim-stroke" d="M168 50 V112"></path>
      </g>
      <g class="art art-pants">
        <path class="kit-bottom-fill" d="M82 16 H172 L190 198 H136 L120 92 L104 198 H68 L82 38 Z"></path>
        <path class="kit-shade" d="M82 16 H172 L190 198 H136 L120 92 L104 198 H68 L82 38 Z" fill="url(#kit-side-bottom-shade)"></path>
        <path class="kit-collar-fill" d="M82 16 H172 V32 H82 Z"></path>
        <path class="kit-trim-stroke" d="M160 52 V176"></path>
      </g>
    </svg>
    <?php
}

function sg_kit_bottom(string $face): void
{
    $shade = 'kit-bottom-shade-' . $face;
    ?>
    <svg class="kit-svg kit-bottom-art" viewBox="0 0 240 220" aria-hidden="true">
      <defs>
        <linearGradient id="<?= sg_h($shade) ?>" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#000" stop-opacity="0.2"></stop>
          <stop offset="0.5" stop-color="#fff" stop-opacity="0.12"></stop>
          <stop offset="1" stop-color="#000" stop-opacity="0.24"></stop>
        </linearGradient>
      </defs>
      <g class="art art-shorts">
        <path class="kit-bottom-fill" d="M58 16 H182 V40 L196 128 H136 L120 78 L104 128 H44 L58 40 Z"></path>
        <path class="kit-shade" d="M58 16 H182 V40 L196 128 H136 L120 78 L104 128 H44 L58 40 Z" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M58 16 H182 V32 H58 Z"></path>
        <path class="kit-trim-stroke" d="M72 58 V112"></path>
        <path class="kit-trim-stroke" d="M168 58 V112"></path>
      </g>
      <g class="art art-pants">
        <path class="kit-bottom-fill" d="M62 14 H178 V36 L190 198 H136 L120 86 L104 198 H50 L62 36 Z"></path>
        <path class="kit-shade" d="M62 14 H178 V36 L190 198 H136 L120 86 L104 198 H50 L62 36 Z" fill="url(#<?= sg_h($shade) ?>)"></path>
        <path class="kit-collar-fill" d="M62 14 H178 V30 H62 Z"></path>
        <path class="kit-trim-stroke" d="M84 56 V176"></path>
        <path class="kit-trim-stroke" d="M156 56 V176"></path>
      </g>
    </svg>
    <?php
}
