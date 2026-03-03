<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type SessionView = {
    id: number;
    title: string;
    joinCode: string;
    status: string;
    joinLink: string;
    hostName: string | null;
};

defineProps<{
    session: SessionView;
}>();
</script>

<template>
    <Head :title="session.title" />

    <div
        class="min-h-screen bg-gradient-to-br from-slate-900 via-cyan-900 to-teal-900 px-6 py-10 text-white"
    >
        <main class="mx-auto w-full max-w-3xl space-y-6">
            <header
                class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur"
            >
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-teal-200 uppercase"
                >
                    Session room
                </p>
                <h1 class="mt-2 text-3xl font-semibold">{{ session.title }}</h1>
                <p class="mt-2 text-sm text-slate-200">
                    Host:
                    <span class="font-medium text-white">{{
                        session.hostName ?? 'Unknown'
                    }}</span>
                </p>
            </header>

            <section
                class="grid gap-4 rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur md:grid-cols-2"
            >
                <div>
                    <p
                        class="text-xs tracking-[0.18em] text-cyan-200 uppercase"
                    >
                        Join code
                    </p>
                    <p class="mt-2 text-3xl font-semibold tracking-wide">
                        {{ session.joinCode }}
                    </p>
                </div>
                <div>
                    <p
                        class="text-xs tracking-[0.18em] text-cyan-200 uppercase"
                    >
                        Status
                    </p>
                    <p class="mt-2 text-lg font-medium capitalize">
                        {{ session.status }}
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p
                        class="text-xs tracking-[0.18em] text-cyan-200 uppercase"
                    >
                        Share link
                    </p>
                    <a
                        :href="session.joinLink"
                        class="mt-2 block truncate text-sm text-white underline decoration-teal-300 underline-offset-4"
                    >
                        {{ session.joinLink }}
                    </a>
                </div>
            </section>

            <Link
                href="/"
                class="inline-flex rounded-lg border border-white/30 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/10"
            >
                Create another session
            </Link>
        </main>
    </div>
</template>
