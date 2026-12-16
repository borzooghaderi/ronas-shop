const button = document.querySelector(".load-more-button");
const latestProducts = document.querySelector("#latest-products");

if (button && latestProducts) {
  button.addEventListener("click", async () => {
    button.disabled = true;
    button.textContent = "Loading...";

    try {
      const data = new FormData();
      data.append("action", "ronas_load_more");
      data.append("page", button.dataset.page);
      data.append("nonce", ronasLoadMore.nonce);

      const response = await fetch(ronasLoadMore.ajax_url, {
        method: "POST",
        body: data,
      });

      if (!response.ok) {
        throw new Error("HTTP " + response.status);
      }

      const json = await response.json();

      if (json.success) {
        latestProducts.insertAdjacentHTML("beforeend", json.data.html);
        button.dataset.page = Number(button.dataset.page) + 1;
      }

      if (!json.data.has_more || !json.data.html) {
        button.remove();
      } else {
        button.disabled = false;
        button.textContent = "Load More";
      }
    } catch (error) {
      console.error(error);
      button.disabled = false;
      button.textContent = "Error, try again";
    }
  });
}
