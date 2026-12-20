@php
    $variant = $variant ?? 'leaf-tl';
@endphp

@if($variant === 'banana-icon')
    <svg width="{{ $size ?? 24 }}" height="{{ $size ?? 24 }}" viewBox="0 0 36 36" fill="none" aria-hidden="true">
        <path d="M9 24C14 27 23 24 28 14C29.5 11 29 7.5 27 6C26 9.5 23 16 16 19C12 20.5 9.5 21 7 20C6.5 21.5 7.2 23 9 24Z" fill="#F5C928" stroke="#56391F" stroke-width="1.6" stroke-linejoin="round"/>
        <path d="M12 27C18 29.5 27 26 31 16C31.5 14 31 11.5 29.5 10C28.5 14 25 20.5 18 23C14.5 24.2 12.2 24.2 10.5 23.8C10.2 25.2 10.8 26.5 12 27Z" fill="#FFE7A3" stroke="#56391F" stroke-width="1.4" stroke-linejoin="round"/>
        <path d="M26.5 6.5L28 4" stroke="#56391F" stroke-width="2" stroke-linecap="round"/>
    </svg>
@elseif($variant === 'leaf-tl')
    <svg class="aj-ornament aj-ornament-tl" width="210" height="210" viewBox="0 0 220 220" fill="none" aria-hidden="true">
        <path d="M-20 -10C40 5 95 45 125 115C65 105 15 65 -20 -10Z" fill="#4E7E2D" opacity="0.92"/>
        <path d="M-20 -10C30 22 72 62 122 112" stroke="#A7C975" stroke-width="2.2"/>
        <path d="M22 16L52 10M44 36L78 32M68 62L102 60" stroke="#A7C975" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M-15 35C25 60 60 105 72 165C25 145 -5 100 -15 35Z" fill="#3B6421" opacity="0.88"/>
        <path d="M-15 35C18 75 45 118 70 162" stroke="#8FB85C" stroke-width="1.8"/>
    </svg>
@elseif($variant === 'leaf-tr')
    <svg class="aj-ornament aj-ornament-tr" width="210" height="210" viewBox="0 0 220 220" fill="none" aria-hidden="true">
        <path d="M240 -10C180 5 125 45 95 115C155 105 205 65 240 -10Z" fill="#4E7E2D" opacity="0.92"/>
        <path d="M240 -10C190 22 148 62 98 112" stroke="#A7C975" stroke-width="2.2"/>
        <path d="M198 16L168 10M176 36L142 32M152 62L118 60" stroke="#A7C975" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M235 45C195 72 160 115 148 175C195 155 225 110 235 45Z" fill="#3B6421" opacity="0.85"/>
    </svg>
@elseif($variant === 'leaf-bl')
    <svg class="aj-ornament aj-ornament-bl" width="200" height="200" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <path d="M-15 210C10 140 55 82 135 58C122 125 65 182 -15 210Z" fill="#4E7E2D" opacity="0.92"/>
        <path d="M-15 210C30 155 78 105 132 60" stroke="#A7C975" stroke-width="2.2"/>
        <path d="M25 168L55 174M50 140L85 146M78 110L110 115" stroke="#A7C975" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M-10 150C2 105 32 68 82 48C68 95 38 130 -10 150Z" fill="#689A3F" opacity="0.82"/>
    </svg>
@elseif($variant === 'leaf-br')
    <svg class="aj-ornament aj-ornament-br" width="200" height="200" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <path d="M215 210C190 140 145 82 65 58C78 125 135 182 215 210Z" fill="#4E7E2D" opacity="0.92"/>
        <path d="M215 210C170 155 122 105 68 60" stroke="#A7C975" stroke-width="2.2"/>
        <path d="M175 168L145 174M150 140L115 146M122 110L90 115" stroke="#A7C975" stroke-width="1.4" stroke-linecap="round"/>
        <path d="M210 150C198 105 168 68 118 48C132 95 162 130 210 150Z" fill="#689A3F" opacity="0.82"/>
    </svg>
@elseif($variant === 'chips-scatter-left')
    <svg class="aj-ornament" style="left: 14px; top: 38%;" width="74" height="140" viewBox="0 0 80 150" fill="none" aria-hidden="true">
        <ellipse cx="32" cy="34" rx="22" ry="15" transform="rotate(-18 32 34)" fill="#F5C928" stroke="#D19A14" stroke-width="1.5"/>
        <ellipse cx="32" cy="34" rx="13" ry="8" transform="rotate(-18 32 34)" fill="#FFE7A3" opacity="0.7"/>
        <circle cx="30" cy="33" r="2" fill="#B57B10"/>
        <circle cx="36" cy="35" r="1.5" fill="#B57B10"/>
        <ellipse cx="48" cy="112" rx="18" ry="12" transform="rotate(24 48 112)" fill="#F5C928" stroke="#D19A14" stroke-width="1.5"/>
        <ellipse cx="48" cy="112" rx="10" ry="6" transform="rotate(24 48 112)" fill="#FFE7A3" opacity="0.7"/>
    </svg>
@elseif($variant === 'chips-scatter-right')
    <svg class="aj-ornament" style="right: 16px; top: 32%;" width="78" height="150" viewBox="0 0 80 160" fill="none" aria-hidden="true">
        <ellipse cx="42" cy="38" rx="22" ry="15" transform="rotate(16 42 38)" fill="#F5C928" stroke="#D19A14" stroke-width="1.5"/>
        <ellipse cx="42" cy="38" rx="13" ry="8" transform="rotate(16 42 38)" fill="#FFE7A3" opacity="0.7"/>
        <ellipse cx="28" cy="118" rx="17" ry="11" transform="rotate(-22 28 118)" fill="#F5C928" stroke="#D19A14" stroke-width="1.5"/>
        <ellipse cx="28" cy="118" rx="9" ry="5.5" transform="rotate(-22 28 118)" fill="#FFE7A3" opacity="0.7"/>
    </svg>
@elseif($variant === 'cocoa-corner-bl')
    <svg class="aj-ornament aj-ornament-bl" width="220" height="180" viewBox="0 0 220 180" fill="none" aria-hidden="true">
        <path d="M-20 80C45 85 95 125 130 190L-20 190Z" fill="#56391F" opacity="0.95"/>
        <path d="M-10 40C55 52 115 95 160 190L125 190C85 118 40 85 -20 75Z" fill="#FFE7A3" opacity="0.85"/>
        <ellipse cx="64" cy="146" rx="20" ry="12" transform="rotate(-28 64 146)" fill="#795536"/>
        <path d="M48 154C59 148 70 142 80 138" stroke="#FFF8E9" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
@elseif($variant === 'cocoa-br')
    <svg class="aj-ornament aj-ornament-br" width="180" height="150" viewBox="0 0 180 160" fill="none" aria-hidden="true">
        <ellipse cx="122" cy="112" rx="30" ry="19" transform="rotate(-24 122 112)" fill="#795536" opacity="0.85"/>
        <path d="M98 122C113 114 128 106 146 100" stroke="#FFE7A3" stroke-width="2.2" stroke-linecap="round"/>
        <ellipse cx="70" cy="136" rx="20" ry="13" transform="rotate(15 70 136)" fill="#56391F" opacity="0.8"/>
        <path d="M54 133C65 136 75 138 86 139" stroke="#FFE7A3" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
@elseif($variant === 'hero-coffee-chips')
    <svg class="aj-ornament aj-ornament-hero-accent" width="160" height="120" viewBox="0 0 160 120" fill="none" aria-hidden="true">
        {{-- Banana chip slices --}}
        <ellipse cx="42" cy="78" rx="20" ry="13" transform="rotate(-18 42 78)" fill="#F5C928" stroke="#D19A14" stroke-width="1.4" opacity="0.88"/>
        <ellipse cx="42" cy="78" rx="11" ry="6.5" transform="rotate(-18 42 78)" fill="#FFE7A3" opacity="0.75"/>
        <ellipse cx="96" cy="96" rx="15" ry="10" transform="rotate(14 96 96)" fill="#F5C928" stroke="#D19A14" stroke-width="1.2" opacity="0.82"/>
        {{-- Roasted coffee beans --}}
        <ellipse cx="122" cy="48" rx="13" ry="8.5" transform="rotate(-32 122 48)" fill="#56391F" opacity="0.78"/>
        <path d="M111 54C118 49 125 45 133 42" stroke="#FFE7A3" stroke-width="1.5" stroke-linecap="round" opacity="0.85"/>
        <ellipse cx="86" cy="30" rx="10" ry="6.5" transform="rotate(20 86 30)" fill="#795536" opacity="0.72"/>
        <path d="M77 28C83 30 89 31 95 32" stroke="#FFE7A3" stroke-width="1.3" stroke-linecap="round" opacity="0.8"/>
    </svg>
@elseif($variant === 'hero-banana-corner')
    <svg class="aj-ornament aj-ornament-hero-banana" width="130" height="110" viewBox="0 0 130 110" fill="none" aria-hidden="true">
        <path d="M22 68C42 82 78 76 98 42C104 31 102 18 94 12C90 26 78 48 52 58C38 63 28 63 18 59C16 63 18 66 22 68Z" fill="#F5C928" stroke="#795536" stroke-width="1.5" stroke-linejoin="round" opacity="0.88"/>
        <path d="M32 78C56 90 92 80 108 46C111 38 109 29 103 24C99 38 86 60 60 69C46 74 37 74 30 72C28 75 29 77 32 78Z" fill="#FFE7A3" stroke="#795536" stroke-width="1.3" stroke-linejoin="round" opacity="0.9"/>
        <path d="M93 13L98 6" stroke="#56391F" stroke-width="2" stroke-linecap="round"/>
    </svg>
@elseif($variant === 'lampung-silhouette')
    <svg class="aj-ornament" style="left: 34%; bottom: 24px; opacity: 0.11;" width="420" height="250" viewBox="0 0 420 250" fill="none" aria-hidden="true">
        <path d="M120 140L210 58L300 140H120Z" fill="#795536"/>
        <path d="M165 78C185 38 198 24 210 10C222 24 235 38 255 78" stroke="#795536" stroke-width="10" stroke-linecap="round"/>
        <path d="M85 160L140 112L195 160H85Z" fill="#795536"/>
        <path d="M225 160L280 112L335 160H225Z" fill="#795536"/>
        <rect x="115" y="140" width="190" height="95" fill="#795536"/>
        <rect x="155" y="165" width="32" height="50" fill="#FFF8E9"/>
        <rect x="233" y="165" width="32" height="50" fill="#FFF8E9"/>
        <rect x="65" y="230" width="290" height="20" rx="4" fill="#795536"/>
    </svg>
@endif
