<x-layout
    :$page
    title="Projects, packages, and experiments by Trevor Morris"
    description="A collection of projects I have created over the years. Some are active, some are dormant, some are open source, and some are experiments.">

    <section class="projects">
        <div>
            <div class="projects__hero">
                <h1>Projects, <span>packages</span>, and experiments by <em>Trevor Morris</em>.</h1>

                <p class="projects__summary">
                    These are a collection of projects I have created over the years.
                    Some are active, some are dormant, some are open source, and some are experiments.
                </p>
            </div>

            <div class="projects__grid">
                @foreach ($projects as $project)
                <x-projects.card :$project class="shadow shadow--hover" />
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
