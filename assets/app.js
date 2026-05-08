const form = document.getElementById("post-form");
const postsList = document.getElementById("posts-list");
const template = document.getElementById("post-template");
const formMessage = document.getElementById("form-message");
const refreshBtn = document.getElementById("refresh-btn");

async function requestApi(method, body = null) {
    const options = {
        method,
        headers: {
            "Content-Type": "application/json",
        },
    };

    if (body) {
        options.body = JSON.stringify(body);
    }

    const response = await fetch("api/posts.php", options);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || "Request failed.");
    }

    return data;
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleString();
}

function clearNode(node) {
    while (node.firstChild) {
        node.firstChild.remove();
    }
}

function createPostElement(post) {
    const clone = template.content.cloneNode(true);
    const item = clone.querySelector(".post-item");
    const author = clone.querySelector(".post-author");
    const date = clone.querySelector(".post-date");
    const content = clone.querySelector(".post-content");
    const editForm = clone.querySelector(".edit-form");
    const editContent = clone.querySelector(".edit-content");
    const editBtn = clone.querySelector(".edit-btn");
    const deleteBtn = clone.querySelector(".delete-btn");
    const saveBtn = clone.querySelector(".save-btn");
    const cancelBtn = clone.querySelector(".cancel-btn");

    item.dataset.id = String(post.id);
    author.textContent = post.is_anonymous === 1 ? "Anonymous" : post.author_name;
    date.textContent = formatDate(post.created_at);
    content.textContent = post.content;
    editContent.value = post.content;

    editBtn.addEventListener("click", () => {
        editForm.classList.remove("hidden");
        editBtn.disabled = true;
        editContent.focus();
    });

    cancelBtn.addEventListener("click", () => {
        editForm.classList.add("hidden");
        editBtn.disabled = false;
        editContent.value = content.textContent;
    });

    saveBtn.addEventListener("click", async () => {
        const updatedContent = editContent.value.trim();
        if (!updatedContent) {
            alert("Updated content cannot be empty.");
            return;
        }

        try {
            await requestApi("PUT", { id: post.id, content: updatedContent });
            content.textContent = updatedContent;
            editForm.classList.add("hidden");
            editBtn.disabled = false;
        } catch (error) {
            alert(error.message);
        }
    });

    deleteBtn.addEventListener("click", async () => {
        const shouldDelete = confirm("Delete this post?");
        if (!shouldDelete) return;

        try {
            await requestApi("DELETE", { id: post.id });
            item.remove();
        } catch (error) {
            alert(error.message);
        }
    });

    return clone;
}

async function loadPosts() {
    postsList.textContent = "Loading posts...";

    try {
        const data = await requestApi("GET");
        clearNode(postsList);

        if (!data.posts || data.posts.length === 0) {
            postsList.textContent = "No posts yet. Be the first to post!";
            return;
        }

        data.posts.forEach((post) => {
            const postElement = createPostElement(post);
            postsList.appendChild(postElement);
        });
    } catch (error) {
        postsList.textContent = error.message;
    }
}

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const authorName = document.getElementById("author_name").value.trim();
    const isAnonymous = document.getElementById("is_anonymous").checked;
    const content = document.getElementById("content").value.trim();

    if (!content) {
        formMessage.textContent = "Message is required.";
        return;
    }

    try {
        await requestApi("POST", {
            author_name: authorName,
            is_anonymous: isAnonymous,
            content,
        });

        form.reset();
        formMessage.textContent = "";
        await loadPosts();
    } catch (error) {
        formMessage.textContent = error.message;
    }
});

refreshBtn.addEventListener("click", loadPosts);

await loadPosts();
