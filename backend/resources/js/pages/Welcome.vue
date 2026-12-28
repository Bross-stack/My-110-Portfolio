<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description: string;
    image: string | null;
    technologies: string[] | null;
    project_url: string | null;
    github_url: string | null;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Shari Mae Repdos | Portfolio" />

    <main>
        <header id="home" class="home">
            <nav class="navbar">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#education">Experience</a>
                <a href="#contact">Contact</a>
                <a href="/login">Admin</a>
            </nav>

            <div class="home-image">
                <div class="image-circle">
                    <img src="/images/Portfolio.jpg" alt="Shari Mae Repdos" />
                </div>
            </div>

            <div class="home-content">
                <p class="hello">HELLO, I'M</p>
                <h1>Shari Mae Repdos</h1>
                <h2>Information Systems Student</h2>

                <p class="description">
                    I am an Information Systems student who enjoys learning
                    new skills, creating projects, and exploring web development.
                </p>

                <p class="quote">
                    Learning, Creating, and Growing Every Day.
                </p>

                <div class="buttons">
                    <a href="#about" class="btn primary">Learn More</a>
                </div>
            </div>
        </header>

        <section id="about" class="about section">
            <h2>About Me</h2>
            <p>
                I am a 4th-year Information Systems student at Caraga State
                University, Butuan City, Philippines.
            </p>
            <p>
                I am interested in web development, programming, user interface
                design, and learning new technologies. I enjoy creating projects
                that allow me to apply what I have learned in my studies.
            </p>
            <p>
                My goal is to continue improving my technical skills and gain
                more experience in developing useful and user-friendly digital solutions.
            </p>

            <h3>My Hobbies</h3>
            <ul class="hobbies-list">
                <li>Listening to music</li>
                <li>Watching movies</li>
                <li>Exploring technology</li>
                <li>Learning new things</li>
            </ul>
        </section>

        <section id="skills" class="skills section">
            <h2>My Skills</h2>

            <div class="skills-container">
                <div class="skill-box">
                    <h3>HTML</h3>
                    <p>Creating structured and organized web pages.</p>
                </div>

                <div class="skill-box">
                    <h3>CSS</h3>
                    <p>Designing clean and attractive web pages.</p>
                </div>

                <div class="skill-box">
                    <h3>Git & GitHub</h3>
                    <p>Managing projects and tracking code changes.</p>
                </div>

                <div class="skill-box">
                    <h3>Research</h3>
                    <p>Gathering information and analyzing data.</p>
                </div>

                <div class="skill-box">
                    <h3>Debugging</h3>
                    <p>Finding and fixing errors in code.</p>
                </div>

                <div class="skill-box">
                    <h3>Python</h3>
                    <p>Learning programming and creating applications.</p>
                </div>
            </div>
        </section>

        <section id="projects" class="section">
            <h2>My Projects</h2>

            <div class="projects-container">
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="project-card"
                >
                    <img
                        v-if="project.image"
                        :src="'/' + project.image"
                        :alt="project.title"
                    />

                    <h3>{{ project.title }}</h3>
                    <p>{{ project.description }}</p>

                    <div class="technologies">
                        <span
                            v-for="technology in project.technologies || []"
                            :key="technology"
                        >
                            {{ technology }}
                        </span>
                    </div>

                    <a
                        v-if="project.github_url"
                        :href="project.github_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="project-btn"
                    >
                        View GitHub
                    </a>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="project-btn"
                    >
                        View Project
                    </a>
                </article>
            </div>
        </section>

        <section id="education" class="education section">
            <h2>Education and Experience</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Education / Experience</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2022–2023</td>
                            <td>Senior High School</td>
                            <td>Las Nieves National High School</td>
                        </tr>
                        <tr>
                            <td>2023–Present</td>
                            <td>Information Systems</td>
                            <td>Caraga State University</td>
                        </tr>
                        <tr>
                            <td>2026</td>
                            <td>Portfolio Development</td>
                            <td>Practicing HTML, CSS, and GitHub</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="contact" class="contact section">
            <h2>Contact Me</h2>
            <p>Email: <a href="mailto:sharimae@gmail.com">sharimae@gmail.com</a></p>
            <p>Location: Butuan City, Philippines</p>

            <div class="contact-form-container">
                <h3>Send Me a Message</h3>
                <form class="contact-form" @submit.prevent>
                    <label>Name</label>
                    <input type="text" placeholder="Enter your name" />

                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" />

                    <label>Subject</label>
                    <input type="text" placeholder="Enter subject" />

                    <label>Message</label>
                    <textarea rows="5" placeholder="Write your message"></textarea>

                    <button type="submit">Send</button>
                </form>
            </div>
        </section>

        <footer>
            <p>© 2026 Shari Mae Repdos | Portfolio</p>
        </footer>
    </main>
</template>

<style src="../../css/portfolio.css"></style>
