// Function to open the modal
function openModal() {
  document.getElementById("noteModal").classList.add("show");
}

// Function to close the modal
function closeModal() {
  document.getElementById("noteModal").classList.remove("show");
}

// Close modal if user clicks outside the modal content
window.onclick = function (e) {
  const modal = document.getElementById("noteModal");
  if (e.target === modal) {
    closeModal();
  }
};

function deleteNote(noteId) {
  window.location.href = `actions/delete_note.php?id=${noteId}`;
}
