<script setup lang="ts">
export type CartoonIconName =
    | 'home'
    | 'book'
    | 'puzzle'
    | 'gamepad'
    | 'chart'
    | 'award'
    | 'lock'
    | 'check'
    | 'sparkles'
    | 'user'
    | 'shield'
    | 'compass'
    | 'pencil'
    | 'trash'
    | 'close'
    | 'arrow-left'
    | 'arrow-right';

withDefaults(
    defineProps<{
        name: CartoonIconName;
        sizeClass?: string;
    }>(),
    {
        sizeClass: 'size-6',
    },
);
</script>

<template>
    <svg
        viewBox="0 0 32 32"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        :class="['shrink-0', sizeClass]"
        :data-cartoon-icon="name"
    >
        <!-- Rumah / Beranda -->
        <template v-if="name === 'home'">
            <path
                d="M6 15.5V26.5C6 27.6 6.9 28.5 8 28.5H24C25.1 28.5 26 27.6 26 26.5V15.5L16 7.5L6 15.5Z"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M13 28.5V20C13 18.9 13.9 18 15 18H17C18.1 18 19 18.9 19 20V28.5H13Z"
                fill="var(--color-icon-blue)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linejoin="round"
            />
            <path
                d="M3.5 15.8L14.7 5.7C15.4 5 16.6 5 17.3 5.7L28.5 15.8C29.1 16.4 28.7 17.5 27.8 17.5H25.2L16 9.2L6.8 17.5H4.2C3.3 17.5 2.9 16.4 3.5 15.8Z"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M10.5 10.5L15.4 6.4"
                stroke="var(--color-icon-white)"
                stroke-width="1.8"
                stroke-linecap="round"
            />
        </template>

        <!-- Buku / Modul Belajar -->
        <template v-else-if="name === 'book'">
            <path
                d="M4.5 8.5C4.5 7.1 5.6 6 7 6H13.5C14.9 6 16 7.1 16 8.5V25.5C14.8 24.4 13.2 24 11.5 24H6.5C5.4 24 4.5 23.1 4.5 22V8.5Z"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M27.5 8.5C27.5 7.1 26.4 6 25 6H18.5C17.1 6 16 7.1 16 8.5V25.5C17.2 24.4 18.8 24 20.5 24H25.5C26.6 24 27.5 23.1 27.5 22V8.5Z"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M8.5 11.5H12.5M8.5 15.5H12.5M19.5 11.5H23.5M19.5 15.5H23.5"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M7.5 8.5H12"
                stroke="var(--color-icon-white)"
                stroke-width="1.6"
                stroke-linecap="round"
            />
        </template>

        <!-- Papan TTS / Grid Kartun -->
        <template v-else-if="name === 'puzzle'">
            <rect
                x="4.5"
                y="4.5"
                width="23"
                height="23"
                rx="5"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <rect
                x="7.5"
                y="7.5"
                width="7.5"
                height="7.5"
                rx="2"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.8"
            />
            <rect
                x="17"
                y="7.5"
                width="7.5"
                height="7.5"
                rx="2"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.8"
            />
            <rect
                x="7.5"
                y="17"
                width="7.5"
                height="7.5"
                rx="2"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.8"
            />
            <rect
                x="17"
                y="17"
                width="7.5"
                height="7.5"
                rx="2"
                fill="var(--color-cartoon-outline)"
            />
            <path
                d="M9.5 9.5H12.5"
                stroke="var(--color-icon-white)"
                stroke-width="1.6"
                stroke-linecap="round"
            />
        </template>

        <!-- Stik Game / Pusat Game Edukasi -->
        <template v-else-if="name === 'gamepad'">
            <path
                d="M8.5 10.5H23.5C26 10.5 28 12.6 28.4 15.2L29.1 20.6C29.4 22.9 27.6 24.8 25.4 24.8C23.9 24.8 22.5 24 21.8 22.7L20.6 20.5H11.4L10.2 22.7C9.5 24 8.1 24.8 6.6 24.8C4.4 24.8 2.6 22.9 2.9 20.6L3.6 15.2C4 12.6 6 10.5 8.5 10.5Z"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M10.5 13.5V18.5M8 16H13"
                stroke="var(--color-icon-cream)"
                stroke-width="2.4"
                stroke-linecap="round"
            />
            <circle
                cx="21.5"
                cy="14.5"
                r="1.7"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.3"
            />
            <circle
                cx="24.2"
                cy="17.2"
                r="1.7"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.3"
            />
            <path
                d="M7.5 12.3H12.5"
                stroke="var(--color-icon-white)"
                stroke-width="1.4"
                stroke-linecap="round"
            />
        </template>

        <!-- Grafik Hasil -->
        <template v-else-if="name === 'chart'">
            <rect
                x="5"
                y="16"
                width="5.5"
                height="10.5"
                rx="2"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
            />
            <rect
                x="13.2"
                y="10.5"
                width="5.5"
                height="16"
                rx="2"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
            />
            <rect
                x="21.5"
                y="5.5"
                width="5.5"
                height="21"
                rx="2"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
            />
            <path
                d="M3.5 26.5H28.5"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linecap="round"
            />
            <path
                d="M23.5 8V10.5"
                stroke="var(--color-icon-white)"
                stroke-width="1.6"
                stroke-linecap="round"
            />
        </template>

        <!-- Piala / Penghargaan -->
        <template v-else-if="name === 'award'">
            <path
                d="M9 6.5H23V13.5C23 17.6 19.9 21 16 21C12.1 21 9 17.6 9 13.5V6.5Z"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M9 9H5.5C4.7 9 4 9.7 4 10.5V12C4 14.5 6 16.5 8.5 16.5H9.5M23 9H26.5C27.3 9 28 9.7 28 10.5V12C28 14.5 26 16.5 23.5 16.5H22.5"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M16 21V25M11 26.5H21"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linecap="round"
            />
            <path
                d="M12.5 9.5H15.5"
                stroke="var(--color-icon-white)"
                stroke-width="1.8"
                stroke-linecap="round"
            />
        </template>

        <!-- Gembok / Terkunci -->
        <template v-else-if="name === 'lock'">
            <path
                d="M10.5 14V10.5C10.5 7.5 13 5 16 5C19 5 21.5 7.5 21.5 10.5V14"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.6"
                stroke-linecap="round"
            />
            <rect
                x="6.5"
                y="13.5"
                width="19"
                height="13.5"
                rx="4"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <circle
                cx="16"
                cy="19.5"
                r="2.2"
                fill="var(--color-cartoon-outline)"
            />
            <path
                d="M16 21V23.5"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M9.5 16.5H13.5"
                stroke="var(--color-icon-white)"
                stroke-width="1.6"
                stroke-linecap="round"
            />
        </template>

        <!-- Centang / Selesai -->
        <template v-else-if="name === 'check'">
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-green)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <path
                d="M10.8 16.3L14.3 19.8L21.5 12.2"
                stroke="var(--color-icon-white)"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </template>

        <!-- Bintang / Aktif & Semangat -->
        <template v-else-if="name === 'sparkles'">
            <path
                d="M15.5 4.5L18.5 11.2L25.5 12.2L20.3 17.2L21.6 24.3L15.5 20.9L9.4 24.3L10.7 17.2L5.5 12.2L12.5 11.2L15.5 4.5Z"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <circle
                cx="25.5"
                cy="6.5"
                r="2"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.6"
            />
        </template>

        <!-- Profil Pengguna -->
        <template v-else-if="name === 'user'">
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-blue)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <circle
                cx="16"
                cy="12.5"
                r="4"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
            />
            <path
                d="M9.5 24.2C10.8 20.8 13.1 19.2 16 19.2C18.9 19.2 21.2 20.8 22.5 24.2"
                fill="var(--color-icon-amber)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linecap="round"
            />
        </template>

        <!-- Perisai Privasi / SEHATI -->
        <template v-else-if="name === 'shield'">
            <path
                d="M16 4.5L25.5 8.2V15.5C25.5 21.3 21.4 25.8 16 27.5C10.6 25.8 6.5 21.3 6.5 15.5V8.2L16 4.5Z"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M12 15.8L14.8 18.6L20.5 12.8"
                stroke="var(--color-icon-white)"
                stroke-width="2.6"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </template>

        <!-- Pensil / Edit -->
        <template v-else-if="name === 'pencil'">
            <path
                d="M21.8 5.2L26.8 10.2C27.5 10.9 27.5 12 26.8 12.7L12.6 26.9L6 27.5L6.6 20.9L20.8 6.7C21.1 6.4 21.5 4.9 21.8 5.2Z"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M18.6 8.4L23.6 13.4"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M21.8 5.2L26.8 10.2L24.5 12.5L19.5 7.5L21.8 5.2Z"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linejoin="round"
            />
            <path
                d="M6.6 20.9L12.6 26.9L6 27.5L6.6 20.9Z"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2"
                stroke-linejoin="round"
            />
        </template>

        <!-- Tong Sampah / Hapus -->
        <template v-else-if="name === 'trash'">
            <path
                d="M12.5 5.5H19.5L20.5 8H11.5L12.5 5.5Z"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.1"
                stroke-linejoin="round"
            />
            <path
                d="M6.5 8.5H25.5"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.4"
                stroke-linecap="round"
            />
            <path
                d="M8.5 9H23.5L22 26C21.9 26.9 21.2 27.5 20.3 27.5H11.7C10.8 27.5 10.1 26.9 10 26L8.5 9Z"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
                stroke-linejoin="round"
            />
            <path
                d="M13 13.5V23M16 13.5V23M19 13.5V23"
                stroke="var(--color-icon-cream)"
                stroke-width="2"
                stroke-linecap="round"
            />
        </template>

        <!-- Panah kiri kartun -->
        <template v-else-if="name === 'arrow-left'">
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-teal)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <path
                d="M18.5 10.5L13 16L18.5 21.5M13.5 16H23"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </template>

        <!-- Panah kanan kartun -->
        <template v-else-if="name === 'arrow-right'">
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <path
                d="M13.5 10.5L19 16L13.5 21.5M9 16H19"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </template>

        <!-- Silang / Batal -->
        <template v-else-if="name === 'close'">
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <path
                d="M12 12L20 20M20 12L12 20"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.6"
                stroke-linecap="round"
            />
        </template>

        <!-- Kompas / Peta Modul -->
        <template v-else>
            <circle
                cx="16"
                cy="16"
                r="11.5"
                fill="var(--color-icon-gold)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="2.2"
            />
            <circle
                cx="16"
                cy="16"
                r="7.8"
                fill="var(--color-icon-cream)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.8"
            />
            <path
                d="M19.8 12.2L17.4 17.4L12.2 19.8L14.6 14.6L19.8 12.2Z"
                fill="var(--color-icon-pink)"
                stroke="var(--color-cartoon-outline)"
                stroke-width="1.8"
                stroke-linejoin="round"
            />
        </template>
    </svg>
</template>
