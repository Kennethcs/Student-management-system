function changeVideo(videoId) {
    event.preventDefault();
    var videoPlayer = document.getElementById('videoPlayer');
    // Asigna la URL del video según el ID proporcionado
    if (videoId === 'video1') {
      videoPlayer.src = "https://www.youtube.com/embed/aKSpjbUc42w?si=ov63V8AgSauQg430";
    } else if (videoId === 'video2') {
      videoPlayer.src = "https://www.youtube.com/embed/BpurN5_a3WU?si=wI-99i-F8PW3BaEN";
    }
    // Agrega más casos según sea necesario para otros videos
  }

function seleccionarCurso(curso) {
  switch (curso) {
      case 'Contabilidad':
          window.location.href = 'agregarContabilidad.html';
          break;
      case 'Excel':
          window.location.href = 'pagina-excel.html';
          break;
      case 'Marketing Digital':
          window.location.href = 'pagina-marketing-digital.html';
          break;
      default:
          break;
  }
}

