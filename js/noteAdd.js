document.addEventListener("DOMContentLoaded", function () {
  const noteForm = document.getElementById("noteAddForm");
  const noteText = document.querySelector(".noteText");
  const notesList = document.getElementById("notesList");

  fetchAndDisplayNotes();

  if (noteForm) {
    noteForm.addEventListener("submit", function (event) {
      event.preventDefault();
      const text = noteText.value.trim();
      if (text === "") {
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Please enter a private note.",
        });
        return;
      }
      const bookId = getBookId();
      fetch("addNote.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `bookId=${bookId}&noteText=${encodeURIComponent(text)}`,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            Swal.fire({
              icon: "success",
              title: "Success",
              text: "Private note submitted successfully",
            });
            addNoteToPage(text, data.noteId);
            saveNoteLocally(data.noteId, text, getUserId(), bookId);
            noteText.value = "";
          } else {
            Swal.fire({
              icon: "error",
              title: "Oops...",
              text: "Error submitting private note.",
            });
          }
        })
        .catch((error) => {
          console.error("Error:", error);
        });
    });
  }

  function getBookId() {
    return bookId;
  }

  function getUserId() {
    return userId;
  }

  function addNoteToPage(text, noteId) {
    const noteDiv = createNoteElement(text, noteId);
    notesList.appendChild(noteDiv);
  }

  function createNoteElement(text, noteId) {
    const noteDiv = document.createElement("div");
    noteDiv.className = "note bg-secondary text-dark p-3 my-3 mx-2 rounded";

    noteDiv.innerHTML = `
          <p>${text}</p>
          <form class="note-actions">
              <input type="hidden" name="noteId" value="${noteId}">
              <button type="submit" name="deleteNote" class="btn btn-danger mr-2">Delete</button>
              <button type="button" class="btn btn-warning">Edit</button>
          </form>
      `;

    const form = noteDiv.querySelector("form");
    const editButton = noteDiv.querySelector(".btn-warning");

    form.addEventListener("submit", function (event) {
      event.preventDefault();
      const hiddenInput = form.querySelector('input[name="noteId"]');
      const noteId = hiddenInput.value;
      deleteNoteLocally(noteId, getUserId(), getBookId());
      deleteNoteFromServer(noteId, noteDiv);
    });

    editButton.addEventListener("click", function () {
      editNote(noteId, noteDiv.querySelector("p"));
    });

    return noteDiv;
  }

  function fetchAndDisplayNotes() {
    const userId = getUserId();
    const bookId = getBookId();

    fetch(`getNotes.php?userId=${userId}&bookId=${bookId}`)
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          data.notes.forEach((note) => {
            if (note.userId === userId && note.bookId === bookId) {
              addNoteToPage(note.text, note.id);
              saveNoteLocally(note.id, note.text, userId, bookId);
            }
          });
        } else {
          console.error("Error fetching notes:", data.message);
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });

    const localNotes = getLocalNotes(userId, bookId);
    if (localNotes) {
      localNotes.forEach((note) => {
        addNoteToPage(note.text, note.id);
      });
    }
  }

  function saveNoteLocally(noteId, text, userId, bookId) {
    let localNotes = JSON.parse(localStorage.getItem("notes")) || [];
    localNotes.push({ id: noteId, text: text, userId: userId, bookId: bookId });
    localStorage.setItem("notes", JSON.stringify(localNotes));
  }

  function getLocalNotes(userId, bookId) {
    let localNotes = JSON.parse(localStorage.getItem("notes")) || [];
    return localNotes.filter(
      (note) => note.userId === userId && note.bookId === bookId
    );
  }

  function deleteNoteLocally(noteId, userId, bookId) {
    let localNotes = JSON.parse(localStorage.getItem("notes")) || [];
    localNotes = localNotes.filter(
      (note) =>
        !(
          note.id === noteId &&
          note.userId === userId &&
          note.bookId === bookId
        )
    );
    localStorage.setItem("notes", JSON.stringify(localNotes));
  }

  function deleteNoteFromServer(noteId, noteDiv) {
    fetch("deleteNote.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `noteId=${noteId}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          Swal.fire({
            icon: "success",
            title: "Success",
            text: "Note deleted successfully",
          });
          notesList.removeChild(noteDiv);
        } else {
          Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Error deleting note.",
          });
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });
  }

  function editNote(noteId, noteContent) {
    Swal.fire({
      title: "Edit your note",
      input: "text",
      inputValue: noteContent.textContent,
      showCancelButton: true,
      confirmButtonText: "Save",
      cancelButtonText: "Cancel",
      inputValidator: (value) => {
        if (!value.trim()) {
          return "Note text cannot be empty";
        }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        const newText = result.value;
        fetch("editNote.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: `noteId=${noteId}&noteText=${encodeURIComponent(newText)}`,
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              Swal.fire({
                icon: "success",
                title: "Success",
                text: "Note edited successfully",
              });
              noteContent.textContent = newText;
              updateLocalNoteText(noteId, newText);
            } else {
              Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Error editing note: " + data.message,
              });
            }
          })
          .catch((error) => {
            console.error("Error:", error);
            Swal.fire({
              icon: "error",
              title: "Oops...",
              text: "Something went wrong!",
            });
          });
      }
    });
  }

  function updateLocalNoteText(noteId, newText) {
    let localNotes = JSON.parse(localStorage.getItem("notes")) || [];
    localNotes.forEach((note) => {
      if (note.id === noteId) {
        note.text = newText;
      }
    });
    localStorage.setItem("notes", JSON.stringify(localNotes));
  }
});
