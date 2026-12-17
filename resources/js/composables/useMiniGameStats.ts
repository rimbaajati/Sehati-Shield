import { http } from '@inertiajs/vue3';
import { ref } from 'vue';
import { complete as completeGame } from '@/routes/game';
import type { MiniGameStats } from '@/types/game';

export function useMiniGameStats(
    gameType: string,
    initialStats: MiniGameStats,
) {
    const stats = ref<MiniGameStats>({ ...initialStats });
    const saving = ref(false);

    async function recordCompletion(payload: {
        score: number;
        total: number;
        moves?: number;
    }): Promise<void> {
        saving.value = true;

        try {
            const response = await http.getClient().request({
                url: completeGame.url({ gameType }),
                method: 'post',
                data: payload,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const raw = response?.data;
            const parsed =
                typeof raw === 'string'
                    ? (JSON.parse(raw) as MiniGameStats)
                    : (raw as MiniGameStats | undefined);

            if (parsed && typeof parsed.plays === 'number') {
                stats.value = parsed;
            }
        } catch {
            // Simpan capaian bersifat pengayaan; kegagalan jaringan tidak menghentikan hasil main lokal.
        } finally {
            saving.value = false;
        }
    }

    return {
        stats,
        saving,
        recordCompletion,
    };
}
