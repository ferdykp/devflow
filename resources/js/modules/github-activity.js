const githubActivitySection = document.querySelector('[data-github-channel]');
if (githubActivitySection && window.Echo) {
  window.Echo.private(githubActivitySection.dataset.githubChannel)
    .listen('.github.activity.updated', () => window.location.reload());
}
