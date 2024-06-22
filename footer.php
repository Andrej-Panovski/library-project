<div id="footer" class="text-center py-5 bg-secondary">
    <h4 id="quote">Loading quote...</h4>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('https://api.quotable.io/random')
            .then(response => response.json())
            .then(data => {
                document.getElementById('quote').innerText = `"${data.content}" - ${data.author}`;
            })
            .catch(error => {
                document.getElementById('quote').innerText = 'Failed to load quote.';
                console.error('Error fetching the quote:', error);
            });
    });
</script>
