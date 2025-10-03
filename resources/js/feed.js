document.addEventListener('DOMContentLoaded', () => {
    console.log('feed.js loaded'); // Debug: Confirm script runs

    // Handle like toggles
    document.querySelectorAll('form[data-like-form] button').forEach(button => {
        console.log('Found like button:', button); // Debug: Confirm buttons are found
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent default form submission
            const form = button.closest('form');
            if (!form) {
                console.error('No form found for like button');
                return;
            }

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response.json();
            })
            .then(data => {
                console.log('Like response:', data); // Debug: Log response
                const icon = button.querySelector('i');
                if (!icon) {
                    console.error('No icon found in button');
                    return;
                }
                icon.classList.toggle('bi-heart-fill', data.status === 'added');
                icon.classList.toggle('bi-heart', data.status === 'removed');
                icon.style.color = data.status === 'added' ? '#ff7a85' : 'inherit';
                // Update the count directly in the button
                button.innerHTML = `<i class="${icon.className}" style="color: ${icon.style.color}"></i> ${data.likes_count}`;
            })
            .catch(error => {
                console.error('Error toggling like:', error);
                alert('Failed to toggle like. Please try again.');
            });
        });
    });

    // Handle comment submits (unchanged, as it works)
    document.querySelectorAll('.comments-section form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                const commentsSection = form.closest('.comments-section');
                const newComment = document.createElement('div');
                newComment.classList.add('comment');
                newComment.style = "margin-bottom: 12px; padding: 8px; background: #0b131c; border-radius: 8px; border: 1px solid rgba(255,255,255,.1);";
                newComment.innerHTML = `
                    <strong style="color: #cfe6dd;">${data.comment.user.name}</strong>: 
                    <span style="color: var(--text, #e6edf3);">${data.comment.body}</span>
                    <small style="color: var(--muted, #a2b3c5); display: block; margin-top: 4px;">just now</small>
                `;
                commentsSection.insertBefore(newComment, form);
                form.querySelector('textarea').value = '';
            })
            .catch(error => {
                console.error('Error posting comment:', error);
                alert('Failed to post comment. Please try again.');
            });
        });
    });
});