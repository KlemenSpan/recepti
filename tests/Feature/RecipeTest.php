<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud(): void
    {
        $this->get('/recipes/create')->assertSee('Najprej');
        $this->post('/categories', ['name' => 'Juhe'])->assertRedirect();
        $c = Category::firstOrFail();
        $this->post('/categories', ['name' => 'Juhe'])->assertSessionHasErrors('name');
        $this->put("/categories/$c->id", ['name' => 'Juhice'])->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Juhice']);
        $this->post('/recipes', ['category_id' => 999, 'minutes' => 0])->assertSessionHasErrors(['category_id', 'title', 'minutes', 'servings', 'ingredients', 'instructions']);
        $data = ['category_id' => $c->id, 'title' => 'Juha', 'minutes' => 20, 'servings' => 2, 'ingredients' => 'Gobe', 'instructions' => 'Skuhaj.'];
        $this->post('/recipes', $data)->assertRedirect();
        $r = Recipe::firstOrFail();
        foreach (['recipes', 'categories'] as $path) {
            foreach (['', '/create', '/1', '/1/edit'] as $suffix) {
                $this->get('/'.$path.$suffix)->assertOk();
            }
        }
        $this->delete("/categories/$c->id")->assertSessionHasErrors('category');
        $data['title'] = 'Gobova juha';
        $this->put("/recipes/$r->id", $data)->assertRedirect();
        $this->get("/categories/$c->id")->assertSee('Gobova juha');
        $this->delete("/recipes/$r->id")->assertRedirect();
        $this->delete("/categories/$c->id")->assertRedirect();
        $this->assertDatabaseCount('recipes', 0);
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_seed(): void
    {
        $this->seed();
        $this->get('/recipes')->assertSee('Palačinke');
        $this->assertDatabaseCount('recipes', 5);
    }
}
