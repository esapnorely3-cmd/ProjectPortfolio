<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight, FolderGit2, MapPin } from '@lucide/vue';
import { dashboard, login } from '@/routes';

interface Project {
    id: number;
    title: string;
    summary: string;
    technologies: string[];
    project_url: string | null;
    source_url: string | null;
}

defineProps<{
    profile: {
        name: string;
        role: string;
        bio: string;
        location: string;
    };
    skills: string[];
    projects: Project[];
}>();
</script>

<template>
    <Head title="Portfolio">
        <meta
            name="description"
            content="A developer portfolio showcasing selected skills and recent projects."
        />
    </Head>

    <main class="min-h-screen bg-[#f4f1ea] text-[#171717] dark:bg-[#11100f] dark:text-[#f5f2ea]">
        <div class="mx-auto max-w-6xl px-5 py-6 sm:px-8 lg:px-12 lg:py-10">
            <nav class="flex items-center justify-between" aria-label="Main navigation">
                <a href="#" class="text-sm font-bold tracking-[0.24em] uppercase">
                    {{ profile.name }}
                </a>

                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="rounded-full border border-[#171717]/15 px-4 py-2 text-sm font-semibold transition hover:border-[#171717]/40 dark:border-white/15 dark:hover:border-white/40"
                >
                    Dashboard
                </Link>
                <Link
                    v-else
                    :href="login()"
                    class="rounded-full border border-[#171717]/15 px-4 py-2 text-sm font-semibold transition hover:border-[#171717]/40 dark:border-white/15 dark:hover:border-white/40"
                >
                    Sign in
                </Link>
            </nav>

            <section class="grid gap-10 pt-16 pb-14 lg:grid-cols-[1.55fr_0.45fr] lg:items-end lg:pt-24 lg:pb-20">
                <div class="flex flex-col gap-6">
                    <p class="flex items-center gap-2 text-sm font-medium text-[#69665f] dark:text-[#aaa79f]">
                        <MapPin class="size-4" aria-hidden="true" />
                        {{ profile.location }}
                    </p>

                    <h1 class="max-w-3xl text-5xl leading-[0.95] font-semibold tracking-[-0.055em] sm:text-7xl lg:text-[6.5rem]">
                        {{ profile.role }}.
                    </h1>

                    <p class="max-w-xl text-lg leading-8 text-[#69665f] dark:text-[#aaa79f]">
                        {{ profile.bio }}
                    </p>
                </div>

                <div class="lg:pb-2">
                    <p class="mb-4 text-xs font-bold tracking-[0.2em] text-[#69665f] uppercase dark:text-[#aaa79f]">
                        Core skills
                    </p>
                    <ul class="flex flex-wrap gap-2">
                        <li
                            v-for="skill in skills"
                            :key="skill"
                            class="rounded-full border border-[#171717]/15 px-3 py-1.5 text-sm dark:border-white/15"
                        >
                            {{ skill }}
                        </li>
                    </ul>
                </div>
            </section>

            <section aria-labelledby="latest-projects">
                <div class="mb-6 flex items-end justify-between border-b border-[#171717]/15 pb-4 dark:border-white/15">
                    <h2 id="latest-projects" class="text-2xl font-semibold tracking-[-0.03em]">
                        Latest projects
                    </h2>
                    <span class="text-sm text-[#69665f] dark:text-[#aaa79f]">
                        {{ projects.length.toString().padStart(2, '0') }}
                    </span>
                </div>

                <div v-if="projects.length" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="(project, index) in projects"
                        :key="project.id"
                        class="group flex min-h-72 flex-col justify-between rounded-[1.75rem] border border-[#171717]/10 bg-[#fbfaf6] p-6 transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_50px_rgba(36,32,22,0.08)] dark:border-white/10 dark:bg-[#1a1917]"
                    >
                        <div>
                            <div class="mb-10 flex items-start justify-between">
                                <span class="text-xs font-bold tracking-[0.18em] text-[#69665f] uppercase dark:text-[#aaa79f]">
                                    0{{ index + 1 }}
                                </span>
                                <div class="flex gap-2">
                                    <a
                                        v-if="project.source_url"
                                        :href="project.source_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="View source code"
                                        class="grid size-9 place-items-center rounded-full border border-[#171717]/15 transition hover:bg-[#171717] hover:text-white dark:border-white/15 dark:hover:bg-white dark:hover:text-[#171717]"
                                    >
                                        <FolderGit2 class="size-4" aria-hidden="true" />
                                    </a>
                                    <a
                                        v-if="project.project_url"
                                        :href="project.project_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="View live project"
                                        class="grid size-9 place-items-center rounded-full bg-[#171717] text-white transition group-hover:-rotate-12 dark:bg-[#f5f2ea] dark:text-[#171717]"
                                    >
                                        <ArrowUpRight class="size-4" aria-hidden="true" />
                                    </a>
                                </div>
                            </div>

                            <h3 class="mb-3 text-2xl font-semibold tracking-[-0.03em]">
                                {{ project.title }}
                            </h3>
                            <p class="leading-7 text-[#69665f] dark:text-[#aaa79f]">
                                {{ project.summary }}
                            </p>
                        </div>

                        <ul class="mt-8 flex flex-wrap gap-2" aria-label="Technologies">
                            <li
                                v-for="technology in project.technologies"
                                :key="technology"
                                class="text-xs font-semibold text-[#69665f] dark:text-[#aaa79f]"
                            >
                                {{ technology }}
                            </li>
                        </ul>
                    </article>
                </div>

                <div
                    v-else
                    class="rounded-[1.75rem] border border-dashed border-[#171717]/20 py-16 text-center text-[#69665f] dark:border-white/20 dark:text-[#aaa79f]"
                >
                    Saved projects will appear here.
                </div>
            </section>
        </div>
    </main>
</template>
