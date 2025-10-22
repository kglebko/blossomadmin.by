<tr>
    <td>{ID}</td>
    <td>{NAME}</td>
    <td><img src="{SITE}/images/{IMAGE}" alt="Фото букета" class="product-image"></td>
    <td>{PRICE} BYN</td>
    <td>{CATEGORIES}</td>
    <td>[{STATUS}]</td>
    <td>{VISIBLE}</td>
    <td>
        <div style="display: flex; gap: 4px;">
            <a href="/byketi/edit-byket/?id={ID}" class="edit-btn" title="Изменить">
                <img src="{ADMIN}/images/edit.svg" alt="Изменить" class="icon">
            </a>

            <form action="/delete_byket.php" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить этот товар?');">
                <input type="hidden" name="product_id" value="{ID}">
                <button type="submit" class="delete-btn" title="Удалить">
                    <img src="{ADMIN}/images/delete.svg" alt="Удалить" class="icon">
                </button>
            </form>
        </div>
    </td>
</tr>
