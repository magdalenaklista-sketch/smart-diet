<div class="card">
    <h2><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: bottom;"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> User Profile</h2>
    <p class="text-secondary">Update your physical stats for accurate AI recommendations.</p>
    
    <form method="POST" action="/profile">
        <div class="grid grid-2">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" value="<?= htmlspecialchars($user['age'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Height (cm)</label>
                <input type="number" step="0.1" name="height" value="<?= htmlspecialchars($user['height'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Weight (kg)</label>
                <input type="number" step="0.1" name="weight" value="<?= htmlspecialchars($user['weight'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="Male" <?= ($user['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($user['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label>Activity Level</label>
                <select name="activity_level">
                    <option value="Sedentary" <?= ($user['activity_level'] ?? '') == 'Sedentary' ? 'selected' : '' ?>>Sedentary</option>
                    <option value="Light" <?= ($user['activity_level'] ?? '') == 'Light' ? 'selected' : '' ?>>Lightly Active</option>
                    <option value="Moderate" <?= ($user['activity_level'] ?? '') == 'Moderate' ? 'selected' : '' ?>>Moderately Active</option>
                    <option value="Active" <?= ($user['activity_level'] ?? '') == 'Active' ? 'selected' : '' ?>>Very Active</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label>Health Condition (e.g. Diabetes, None)</label>
            <input type="text" name="health_condition" value="<?= htmlspecialchars($user['health_condition'] ?? 'None') ?>">
        </div>

        <div class="form-group">
            <label>Diet Goal</label>
            <select name="diet_goal">
                <option value="Maintain" <?= ($user['diet_goal'] ?? '') == 'Maintain' ? 'selected' : '' ?>>Maintain Weight</option>
                <option value="Lose" <?= ($user['diet_goal'] ?? '') == 'Lose' ? 'selected' : '' ?>>Lose Weight</option>
                <option value="Gain" <?= ($user['diet_goal'] ?? '') == 'Gain' ? 'selected' : '' ?>>Gain Muscle/Weight</option>
            </select>
        </div>

        <hr style="margin: 2rem 0; border: 0; border-top: 1px solid #e2e8f0;">

        <div class="form-group">
            <label>OpenRouter API Key (Required for AI)</label>
            <input type="password" name="api_key" value="<?= htmlspecialchars($apiKey ?? '') ?>" placeholder="sk-or-...">
        </div>

        <button type="submit">Save Profile</button>
    </form>
</div>
