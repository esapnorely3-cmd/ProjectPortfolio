
<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

interface Project {
    id: number;
    title: string;
    summary: string;
    technologies: string[];
    project_url: string | null;
    source_url: string | null;
    created_at: string;
}

interface ProjectForm {
    title: string;
    summary: string;
    technologies: string;
    project_url: string;
    source_url: string;
}

const props = defineProps<{
    projects: Project[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const emptyForm: ProjectForm = {
    title: '',
    summary: '',
    technologies: '',
    project_url: '',
    source_url: '',
};

const formValues = ref<ProjectForm>({ ...emptyForm });
const editingProject = ref<Project | null>(null);
const formKey = ref(0);
const serverErrors = ref<Record<string, string>>({});
const processing = ref(false);

function resetForm() {
    formValues.value = { ...emptyForm };
    editingProject.value = null;
    serverErrors.value = {};
    formKey.value++;
}

function editProject(project: Project) {
    editingProject.value = project;

    formValues.value = {
        title: project.title,
        summary: project.summary,
        technologies: project.technologies.join(', '),
        project_url: project.project_url ?? '',
        source_url: project.source_url ?? '',
    };

    serverErrors.value = {};
    formKey.value++;
}

function submitProject(data: ProjectForm) {
    processing.value = true;
    serverErrors.value = {};

    const payload = {
        title: data.title,
        summary: data.summary,
        technologies: data.technologies
            .split(',')
            .map((technology) => technology.trim())
            .filter((technology) => technology.length > 0),
        project_url: data.project_url || null,
        source_url: data.source_url || null,
    };

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
        },
        onError: (errors: Record<string, string>) => {
            serverErrors.value = errors;
        },
        onFinish: () => {
            processing.value = false;
        },
    };

    if (editingProject.value) {
        router.put(
            `/projects/${editingProject.value.id}`,
            payload,
            options,
        );
    } else {
        router.post('/projects', payload, options);
    }
}

function deleteProject(project: Project) {
    if (!window.confirm(`Are you sure you want to delete "${project.title}"?`)) {
        return;
    }

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingProject.value?.id === project.id) {
                resetForm();
            }
        },
    });
}
</script>

<template>
    <Head title="Project Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                Project Management
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Add, update, and manage your portfolio projects.
            </p>
        </div>

        <!-- Project Form -->
        <section class="rounded-xl border p-5 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-semibold">
                    {{ editingProject ? 'Edit Project' : 'Add New Project' }}
                </h2>
                <p class="text-sm text-muted-foreground">
                    Enter your project details below.
                </p>
            </div>

            <FormKit
                :key="formKey"
                type="form"
                :value="formValues"
                :actions="false"
                @submit="submitProject"
            >
                <div class="grid gap-4 md:grid-cols-2">
                    <FormKit
                        type="text"
                        name="title"
                        label="Project Title"
                        placeholder="Enter project title"
                        validation="required|length:3,255"
                    />

                    <FormKit
                        type="text"
                        name="technologies"
                        label="Technologies"
                        placeholder="Laravel, Vue, PostgreSQL"
                        help="Separate technologies with commas."
                        validation="required"
                    />
                </div>

                <FormKit
                    type="textarea"
                    name="summary"
                    label="Project Description"
                    placeholder="Describe your project..."
                    validation="required"
                    rows="4"
                />

                <div class="grid gap-4 md:grid-cols-2">
                    <FormKit
                        type="url"
                        name="project_url"
                        label="Live Project URL"
                        placeholder="https://example.com"
                    />

                    <FormKit
                        type="url"
                        name="source_url"
                        label="Source Code URL"
                        placeholder="https://github.com/username/project"
                    />
                </div>

                <div
                    v-if="Object.keys(serverErrors).length"
                    class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700"
                    role="alert"
                >
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-1 list-inside list-disc">
                        <li v-for="(error, field) in serverErrors" :key="field">
                            {{ error }}
                        </li>
                    </ul>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    <button
                        type="submit"
                        :disabled="processing"
                        class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground hover:opacity-90 disabled:opacity-50"
                    >
                        {{
                            processing
                                ? 'Saving...'
                                : editingProject
                                  ? 'Update Project'
                                  : 'Add Project'
                        }}
                    </button>

                    <button
                        v-if="editingProject"
                        type="button"
                        class="rounded-lg border px-5 py-2.5 text-sm font-semibold hover:bg-muted"
                        @click="resetForm"
                    >
                        Cancel Edit
                    </button>
                </div>
            </FormKit>
        </section>

        <!-- Project List -->
        <section class="rounded-xl border p-5 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Your Projects</h2>
                    <p class="text-sm text-muted-foreground">
                        Manage your saved portfolio projects.
                    </p>
                </div>

                <span class="rounded-full bg-muted px-3 py-1 text-sm font-medium">
                    {{ props.projects.length }} projects
                </span>
            </div>

            <div
                v-if="props.projects.length === 0"
                class="rounded-lg border border-dashed p-8 text-center"
            >
                <p class="font-medium">No projects yet.</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add your first project using the form above.
                </p>
            </div>

            <div v-else class="space-y-4">
                <article
                    v-for="project in props.projects"
                    :key="project.id"
                    class="rounded-lg border p-4"
                >
                    <div class="flex flex-col justify-between gap-4 sm:flex-row">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold">
                                {{ project.title }}
                            </h3>

                            <p class="mt-2 whitespace-pre-line text-sm text-muted-foreground">
                                {{ project.summary }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <span
                                    v-for="technology in project.technologies"
                                    :key="technology"
                                    class="rounded-full bg-muted px-3 py-1 text-xs"
                                >
                                    {{ technology }}
                                </span>
                            </div>

                            <div class="mt-3 flex flex-wrap gap-4 text-sm">
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-primary underline"
                                >
                                    Live Project
                                </a>

                                <a
                                    v-if="project.source_url"
                                    :href="project.source_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-primary underline"
                                >
                                    Source Code
                                </a>
                            </div>
                        </div>

                        <div class="flex shrink-0 gap-2 sm:self-start">
                            <button
                                type="button"
                                class="rounded-lg border px-3 py-2 text-sm font-medium hover:bg-muted"
                                @click="editProject(project)"
                            >
                                Edit
                            </button>

                            <button
                                type="button"
                                class="rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                                @click="deleteProject(project)"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
