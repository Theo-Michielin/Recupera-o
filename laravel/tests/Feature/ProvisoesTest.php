<?php

namespace Tests\Feature;

use App\Models\Provisoes;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProvisoesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function usuario(string $email = 'maria@email.com'): Usuario
    {
        return Usuario::create([
            'nome' => 'Maria Souza',
            'email' => $email,
            'senha' => Hash::make('segredo123'),
        ]);
    }

    private function dados(array $mudar = []): array
    {
        return array_merge([
            'nome' => 'Salário',
            'descricao' => 'Pagamento mensal',
            'modo' => 'entrada',
            'valor' => '4850.00',
            'vencimento' => '2026-12-05',
            'frequencia' => 'mensal',
            'datainicio' => '2026-01-01',
            'datafim' => '2026-12-31',
        ], $mudar);
    }

    public function test_tela_lista_entradas_e_saidas_em_colunas_separadas(): void
    {
        $usuario = $this->usuario();
        $usuario->provisoes()->create($this->dados());
        $usuario->provisoes()->create($this->dados([
            'nome' => 'Aluguel',
            'descricao' => 'Aluguel mensal',
            'modo' => 'gasto',
            'valor' => '1200.00',
        ]));

        $this->actingAs($usuario)
            ->get(route('provisao'))
            ->assertOk()
            ->assertSee('Entradas')
            ->assertSee('Saídas')
            ->assertSee('Salário')
            ->assertSee('Aluguel');
    }

    public function test_cria_provisao_vinculada_ao_usuario_logado(): void
    {
        $usuario = $this->usuario();

        $this->actingAs($usuario)
            ->post(route('provisao.salvar'), $this->dados())
            ->assertRedirect(route('provisao'));

        $provisao = Provisoes::firstOrFail();
        $this->assertSame($usuario->id, $provisao->usuario_id);
        $this->assertSame('Salário', $provisao->nome);
        $this->assertSame('entrada', $provisao->modo);
        $this->assertSame(4850.0, $provisao->valor);
    }

    public function test_nao_lista_provisoes_de_outro_usuario(): void
    {
        $outro = $this->usuario('outro@email.com');
        $outro->provisoes()->create($this->dados(['nome' => 'Provisão privada']));

        $this->actingAs($this->usuario())
            ->get(route('provisao'))
            ->assertDontSee('Provisão privada')
            ->assertSee('Nenhuma entrada cadastrada.');
    }

    public function test_rejeita_tipo_frequencia_e_periodo_invalidos(): void
    {
        $this->actingAs($this->usuario())
            ->post(route('provisao.salvar'), $this->dados([
                'modo' => 'outro',
                'frequencia' => 'semanal',
                'datainicio' => '2026-12-31',
                'datafim' => '2026-01-01',
            ]))
            ->assertSessionHasErrors(['modo', 'frequencia', 'datafim']);

        $this->assertSame(0, Provisoes::count());
    }

    public function test_provisoes_exigem_usuario_autenticado(): void
    {
        $this->get(route('provisao'))->assertRedirect(route('login'));
        $this->post(route('provisao.salvar'), $this->dados())->assertRedirect(route('login'));
        $this->assertSame(0, Provisoes::count());
    }
}
