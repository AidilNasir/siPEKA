import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { transform as lightningTransform } from 'lightningcss';

/**
 * Downlevel CSS colors (oklch, color-mix, and gradient `in oklab` interpolation)
 * so Tailwind v4 output renders cleanly in Chrome 109 (Windows 7) as well as modern browsers.
 */
function chrome109ColorCompat() {
    const parseRgb = (value) => {
        const v = value.trim().toLowerCase();
        if (v === 'white' || v === '#fff') return [255, 255, 255];
        if (v === 'black' || v === '#000') return [0, 0, 0];

        const hex6 = v.match(/^#([0-9a-f]{6})$/i);
        if (hex6) {
            const int = parseInt(hex6[1], 16);
            return [(int >> 16) & 255, (int >> 8) & 255, int & 255];
        }

        const hex3 = v.match(/^#([0-9a-f]{3})$/i);
        if (hex3) {
            const [r, g, b] = hex3[1].split('').map((c) => parseInt(c + c, 16));
            return [r, g, b];
        }

        const rgb = v.match(/^rgba?\(\s*(\d+)\s*[, ]\s*(\d+)\s*[, ]\s*(\d+)/i);
        if (rgb) {
            return [Number(rgb[1]), Number(rgb[2]), Number(rgb[3])];
        }

        return null;
    };

    const downlevelCss = (fileName, rawCss) => {
        // Step 1: Convert all oklch() / oklab() color literals to sRGB hex/rgb via LightningCSS
        const pass1 = lightningTransform({
            filename: fileName,
            code: Buffer.from(rawCss),
            minify: false,
            targets: { chrome: 109 << 16 },
        }).code.toString('utf8');

        // Step 2: Collect resolved --color-* variables from :root / :host
        const colorVars = new Map();
        const varRegex = /(--[a-z0-9-]+)\s*:\s*([^;{}]+);/gi;
        let match;
        while ((match = varRegex.exec(pass1)) !== null) {
            const rgb = parseRgb(match[2]);
            if (rgb) {
                colorVars.set(match[1], rgb);
            }
        }

        // Step 3: Strip `in oklab` / `in oklch` / `in srgb` interpolation syntax from gradients
        let compatCss = pass1.replace(
            /((?:linear|radial|conic)-gradient\([^;{}]*?)\s+in\s+(?:oklab|oklch|srgb|hsl|hwb|lab|lch)(?:\s+(?:shorter|longer|increasing|decreasing)\s+hue)?/gi,
            '$1'
        );
        compatCss = compatCss.replace(
            /(--tw-gradient-position\s*:\s*[^;{}]*?)\s+in\s+(?:oklab|oklch|srgb|hsl|hwb|lab|lch)(?:\s+(?:shorter|longer|increasing|decreasing)\s+hue)?/gi,
            '$1'
        );

        // Step 4: Resolve `color-mix(in oklab, <color|var> <pct>%, transparent)` to rgba(...)
        compatCss = compatCss.replace(
            /color-mix\(\s*in\s+(?:oklab|oklch|srgb)\s*,\s*(var\((--[a-z0-9-]+)\)|#[0-9a-f]{3,8}|rgba?\([^)]+\)|currentcolor|white|black)\s+([\d.]+)%\s*,\s*transparent\s*\)/gi,
            (full, colorToken, varName, pct) => {
                const alpha = Math.max(0, Math.min(1, Number(pct) / 100));
                if (colorToken.toLowerCase() === 'currentcolor') {
                    return 'currentColor';
                }
                const rgb = varName ? colorVars.get(varName) : parseRgb(colorToken);
                if (!rgb) {
                    return full;
                }
                return `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${Number(alpha.toFixed(4))})`;
            }
        );

        // Step 5: Re-minify cleanly for Chrome 109
        return lightningTransform({
            filename: fileName,
            code: Buffer.from(compatCss),
            minify: true,
            targets: { chrome: 109 << 16 },
        }).code;
    };

    return {
        name: 'chrome-109-color-compat',
        apply: 'build',
        enforce: 'post',
        generateBundle(_options, bundle) {
            for (const [fileName, asset] of Object.entries(bundle)) {
                if (asset.type === 'asset' && fileName.endsWith('.css')) {
                    asset.source = downlevelCss(fileName, asset.source.toString());
                }
            }
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        chrome109ColorCompat(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
