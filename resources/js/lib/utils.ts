import type { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx } from 'clsx';
import type { ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}

export function parseHttpJson<T extends object>(response: unknown): T {
    const raw = (response as { data?: unknown } | null | undefined)?.data;

    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        return trimmed ? (JSON.parse(trimmed) as T) : ({} as T);
    }

    return (raw && typeof raw === 'object' ? raw : {}) as T;
}
