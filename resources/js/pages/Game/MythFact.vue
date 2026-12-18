<script setup lang="ts">
import { computed } from 'vue';
import BinaryChoiceGame, {
    type BinaryChoiceCard,
} from '@/components/game/BinaryChoiceGame.vue';
import type { MiniGameStats, MythFactItem } from '@/types/game';

const props = defineProps<{
    items: MythFactItem[];
    stats: MiniGameStats;
}>();

const cards = computed<BinaryChoiceCard[]>(() =>
    props.items.map((item) => ({
        id: item.id,
        prompt: item.statement,
        badge: item.category,
        correctSide: item.isFact ? 'right' : 'left',
        explanation: item.explanation,
    })),
);
</script>

<template>
    <BinaryChoiceGame
        game-type="myth_fact"
        page-title="Mitos vs Fakta"
        subtitle="Tentukan apakah pernyataan berikut termasuk Mitos atau Fakta."
        icon="sparkles"
        :cards="cards"
        left-label="Mitos"
        right-label="Fakta"
        :initial-stats="stats"
        background-image="/storage/images/mitosfakta.jpeg"
    />
</template>
