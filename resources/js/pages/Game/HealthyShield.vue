<script setup lang="ts">
import { computed } from 'vue';
import BinaryChoiceGame, {
    type BinaryChoiceCard,
} from '@/components/game/BinaryChoiceGame.vue';
import type { HealthyShieldItem, MiniGameStats } from '@/types/game';

const props = defineProps<{
    items: HealthyShieldItem[];
    stats: MiniGameStats;
}>();

const cards = computed<BinaryChoiceCard[]>(() =>
    props.items.map((item) => ({
        id: item.id,
        prompt: item.label,
        correctSide: item.isShield ? 'left' : 'right',
        explanation: item.explanation,
    })),
);
</script>

<template>
    <BinaryChoiceGame
        game-type="healthy_shield"
        page-title="Perisai Sehat"
        subtitle="Pilah apakah kebiasaan ini memperkuat Perisai Sehat atau termasuk Faktor Risiko!"
        icon="shield"
        stage-badge="ARENA PERTAHANAN"
        :cards="cards"
        left-label="Perisai Sehat"
        left-description="Kebiasaan baik pelindung tubuh"
        right-label="Faktor Risiko"
        right-description="Hal yang perlu dihindari"
        :initial-stats="stats"
        background-image="/storage/images/perisaisehat.jpeg"
    />
</template>
