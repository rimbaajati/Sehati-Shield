import { readFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { describe, expect, it } from 'vitest';
import { cn, toUrl } from '@/lib/utils';

describe('SEHATI frontend utilities & theme tokens', () => {
    it('merges Tailwind class names cleanly via cn()', () => {
        expect(cn('px-2', 'px-4', 'text-sm')).toBe('px-4 text-sm');
    });

    it('resolves string and object href values via toUrl()', () => {
        expect(toUrl('/beranda')).toBe('/beranda');
        expect(toUrl({ url: '/persetujuan', method: 'get' })).toBe(
            '/persetujuan',
        );
    });

    it('defines required SEHATI theme and TTS CSS variables in theme.css', () => {
        const themeCss = readFileSync(
            resolve(process.cwd(), 'resources/css/theme.css'),
            'utf8',
        );

        const requiredTokens = [
            '--color-bg-soft',
            '--color-card-bg',
            '--gradient-brand',
            '--color-text-primary',
            '--color-status-done-bg',
            '--color-status-active-bg',
            '--color-status-locked-bg',
            '--color-cell-word-highlight',
            '--color-cell-active-bg',
            '--color-cell-active-ring',
            '--tap-target-min: 44px',
            '--font-body-family',
            '--font-display-family',
        ];

        for (const token of requiredTokens) {
            expect(themeCss).toContain(token);
        }
    });
});
