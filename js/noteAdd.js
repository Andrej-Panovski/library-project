document.addEventListener("DOMContentLoaded", function () {
  const noteForm = document.getElementById("noteAddForm");
  const noteText = document.querySelector(".noteText");
  const notesList = document.getElementById("notesList");

  // Fetch and display notes on page load
  fetchAndDisplayNotes();

  if (noteForm) {
    noteForm.addEventListener("submit", function (event) {
      event.preventDefault();
      const text = noteText.value.trim();
      if (text === "") {
        alert("Please enter a private note.");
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
            alert("Private note submitted successfully");
            addNoteToPage(text, data.noteId); // Add note to page
            saveNoteLocally(data.noteId, text, getUserId(), bookId); // Save note locally
            noteText.value = ""; // Clear the textarea after submitting
          } else {
            alert("Error submitting private note.");
          }
        })
        .catch((error) => {
          console.error("Error:", error);
        });
    });
  }

  function getBookId() {
    // Replace with your logic to get bookId
    return bookId;
  }

  function getUserId() {
    // Replace with your logic to get userId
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

    // Add event listener for the delete button
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      const hiddenInput = form.querySelector('input[name="noteId"]');
      const noteId = hiddenInput.value;
      deleteNoteLocally(noteId, getUserId(), getBookId()); // Remove note from local storage
      deleteNoteFromServer(noteId, noteDiv); // Remove note from server
    });

    // Add event listener for the edit button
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
            // Check if the note belongs to the current user and book
            if (note.userId === userId && note.bookId === bookId) {
              addNoteToPage(note.text, note.id);
              saveNoteLocally(note.id, note.text, userId, bookId); // Save fetched notes locally
            }
          });
        } else {
          console.error("Error fetching notes:", data.message);
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });

    // Retrieve and display notes from local storage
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
          alert("Note deleted successfully");
          notesList.removeChild(noteDiv); // Remove note from the DOM
        } else {
          alert("Error deleting note.");
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });
  }

  function editNote(noteId, noteContent) {
    const newText = prompt("Edit your note:", noteContent.textContent);
    if (newText && newText.trim() !== "") {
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
            alert("Note edited successfully");
            noteContent.textContent = newText;
            updateLocalNoteText(noteId, newText); // Update note text in local storage
          } else {
            alert("Error editing note: " + data.message);
          }
        })
        .catch((error) => {
          console.error("Error:", error);
        });
    }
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
