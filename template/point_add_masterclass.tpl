<div class="form-row">
                <label>Наименование</label>
                <input type="text" name="name" placeholder="Наименование" required>
            </div>
        
            <div class="form-row">
                <label>Фото</label>
                <div class="file-upload">
                    <label class="custom-file-upload">
                        <input type="file" name="photo" accept="image/*">
                        Выберите файл
                    </label>
                    <span class="file-name">Файл не выбран</span>
                </div>
            </div>            
        
            <div class="form-row">
                <label>Стоимость/чел.</label>
                <input type="number" name="price" placeholder="Стоимость" required>
            </div>
        
            <div class="form-row">
                <label>Позиция</label>
                <input type="number" name="position" placeholder="Порядковый номер">
            </div>

            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1">
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Добавить</button>
            </div>