<div class="random-note" id="random-note">
    <blockquote id="random-note__text"></blockquote>
    <cite id="random-note__page"></cite>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notes = {!! json_encode($page->notes['items']) !!};
        const meta = {!! json_encode($page->notes['meta']) !!};
        const pick = notes[Math.floor(Math.random() * notes.length)];

        document.getElementById('random-note__text').textContent = pick.note;

        const cite = document.getElementById('random-note__page');
        cite.textContent = pick.attribution;
    });
</script>
