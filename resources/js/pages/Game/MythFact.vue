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
        subtitle="Uji kejelianmu membedakan mana Mitos keliru dan mana Fakta medis!"
        icon="sparkles"
        stage-badge="ARENA MITOS VS FAKTA"
        :cards="cards"
        left-label="Mitos"
        left-description="Anggapan keliru / tidak tepat"
        right-label="Fakta"
        right-description="Informasi medis yang benar"
        :initial-stats="stats"
        background-image="/storage/images/mitosfakta.jpeg"
    />
</template>
