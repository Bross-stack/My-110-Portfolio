<script setup lang="ts">
import { useForm, router, Head } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Project {
    id: number;
    title: string;
    slug: string;
    description: string;
    image: string | null;
    technologies: string[] | null;
    project_url: string | null;
    github_url: string | null;
    is_featured: boolean;
    sort_order: number;
}

defineProps<{
    projects: Project[];
}>();

const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    slug: '',
    description: '',
    image: '',
    technologies_text: '',
    project_url: '',
    github_url: '',
    is_featured: false,
    sort_order: 0,
});

function resetForm() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
}

function editProject(project: Project) {
    editingId.value = project.id;

    form.title = project.title;
    form.slug = project.slug;
    form.description = project.description;
    form.image = project.image || '';
    form.technologies_text = (project.technologies || []).join(', ');
    form.project_url = project.project_url || '';
    form.github_url = project.github_url || '';
    form.is_featured = project.is_featured;
    form.sort_order = project.sort_order;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function submitForm() {
    const url = editingId.value
        ? `/admin/projects/${editingId.value}`
        : '/admin/projects';

    form.transform((data) => ({
        title: data.title,
        slug: data.slug,
        description: data.description,
        image: data.image || null,
        technologies: data.technologies_text
            .split(',')
            .map((item) => item.trim())
            .filter((item) => item !== ''),
        project_url: data.project_url || null,
        github_url: data.github_url || null,
        is_featured: data.is_featured,
        sort_order: Number(data.sort_order),
    }));

    if (editingId.value) {
        form.put(url, {
            onSuccess: resetForm,
        });
    } else {
        form.post(url, {
            onSuccess: resetForm,
        });
    }
}

function deleteProject(id: number) {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/admin/projects/${id}`);
    }
}
</script>

<template>
    <Head title="Admin - Manage Projects" />

    <main class="admin-page">
        <header class="admin-header">
            <div>
                <h1>Portfolio Admin</h1>
                <p>Manage your portfolio projects.</p>
            </div>

            <div class="admin-links">
                <a href="/">View Portfolio</a>
                <a href="/dashboard">Dashboard</a>
            </div>
        </header>

        <section class="admin-form">
            <h2>{{ editingId ? 'Edit Project' : 'Add New Project' }}</h2>

            <form @submit.prevent="submitForm">
                <label>Project Title</label>
                <input v-model="form.title" type="text" required />
                <small v-if="form.errors.title">{{ form.errors.title }}</small>

                <label>Project Slug</label>
                <input v-model="form.slug" type="text" required />
                <small v-if="form.errors.slug">{{ form.errors.slug }}</small>

                <label>Description</label>
                <textarea v-model="form.description" rows="3" required />
                <small v-if="form.errors.description">{{ form.errors.description }}</small>

                <label>Image Path</label>
                <input
                    v-model="form.image"
                    type="text"
                    placeholder="images/my-project.jpg.png"
                />

                <label>Technologies (separate with commas)</label>
                <input
                    v-model="form.technologies_text"
                    type="text"
                    placeholder="HTML, CSS, JavaScript"
                />

                <label>GitHub URL</label>
                <input v-model="form.github_url" type="url" />

                <label>Project URL</label>
                <input v-model="form.project_url" type="url" />

                <label>Display Order</label>
                <input v-model.number="form.sort_order" type="number" />

                <label class="featured">
                    <input v-model="form.is_featured" type="checkbox" />
                    Featured Project
                </label>

                <button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Saving...' : editingId ? 'Update Project' : 'Add Project' }}
                </button>

                <button
                    v-if="editingId"
                    type="button"
                    class="cancel-button"
                    @click="resetForm"
                >
                    Cancel
                </button>
            </form>
        </section>

        <section class="admin-list">
            <h2>Existing Projects</h2>

            <article
                v-for="project in projects"
                :key="project.id"
                class="admin-project"
            >
                <div>
                    <h3>{{ project.title }}</h3>
                    <p>{{ project.description }}</p>
                    <small>{{ (project.technologies || []).join(', ') }}</small>
                </div>

                <div class="project-actions">
                    <button @click="editProject(project)">Edit</button>
                    <button class="delete-button" @click="deleteProject(project.id)">
                        Delete
                    </button>
                </div>
            </article>

            <p v-if="projects.length === 0">No projects found.</p>
        </section>
    </main>
</template>

<style scoped>
.admin-page {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    color: #333;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.admin-header h1 {
    color: #168b8b;
}

.admin-links a {
    margin-left: 15px;
    color: #168b8b;
}

.admin-form,
.admin-list {
    padding: 25px;
    margin-bottom: 30px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 10px;
}

.admin-form form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.admin-form input:not([type="checkbox"]),
.admin-form textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.admin-form label {
    font-weight: bold;
    margin-top: 8px;
}

.featured {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-page button {
    padding: 10px 16px;
    border: none;
    border-radius: 5px;
    background: #168b8b;
    color: white;
    cursor: pointer;
}

.admin-page button:disabled {
    opacity: 0.6;
}

.admin-page .cancel-button {
    background: #777;
}

.admin-project {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #ddd;
}

.project-actions {
    display: flex;
    gap: 8px;
}

.admin-page .delete-button {
    background: #c0392b;
}

.admin-form small {
    color: #c0392b;
}

@media (max-width: 600px) {
    .admin-header,
    .admin-project {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
