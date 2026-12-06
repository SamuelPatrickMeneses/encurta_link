<?php

declare(strict_types=1);

namespace Tests\Feature\Preview;

use App\Models\Link;
use App\Models\User;
use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class PreviewPagesTest extends TestCase
{
    public function testHomeListaTodasAsTelasDePrevia(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('Teste as telas do EncurtaLink')
            ->assertSee('9 rotas de teste');

        $xpath = $this->xpath($response);

        foreach ($this->previewUrls() as $url) {
            $this->assertLink($xpath, $url);
        }

        $this->assertSame(
            9,
            count($this->nodes($xpath, '//a[contains(concat(" ", normalize-space(@class), " "), " group ")]')),
            'A home deve mostrar um card para cada tela de prévia.'
        );
    }

    public function testDashboardExigeAutenticacao(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function testLoginTemFormularioDeCredenciaisComEnvioReal(): void
    {
        $response = $this->get(route('login'))
            ->assertOk()
            ->assertSee('Entrar')
            ->assertSee('Contas de teste');

        $xpath = $this->xpath($response);

        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                sprintf('//form[@method="POST" and @action="%s"]', route('login.store'))
            ))
        );
        $this->assertSame(1, count($this->nodes($xpath, '//form//input[@name="_token"]')));
        $this->assertInput($xpath, 'email', 'email');
        $this->assertInput($xpath, 'password', 'password');
        $this->assertInput($xpath, 'remember', 'checkbox');
        $this->assertSame(1, count($this->nodes($xpath, '//button[@data-password-toggle="password"]')));
        $this->assertSubmitButton($xpath, 'Entrar');
        $this->assertLink($xpath, route('password.request'));
        $this->assertLink($xpath, route('register'));
        $this->assertLink($xpath, route('home'));
    }

    public function testLayoutDeAutenticacaoIncluiComportamentoDoToggleDeSenha(): void
    {
        $response = $this->get(route('login'))->assertOk();

        $response->assertSee("document.querySelectorAll('[data-password-toggle]')", false)
            ->assertSee("button.textContent = isPassword ? 'Ocultar' : 'Mostrar'", false);
    }

    public function testCadastroTemTodosOsCamposEConfirmacaoDeSenha(): void
    {
        $response = $this->get(route('register'))
            ->assertOk()
            ->assertSee('Criar conta')
            ->assertSee('pelo menos 8 caracteres');

        $xpath = $this->xpath($response);

        $this->assertFormAction($xpath, route('register.store'));
        $this->assertInput($xpath, 'name', 'text');
        $this->assertInput($xpath, 'email', 'email');
        $this->assertInput($xpath, 'password', 'password');
        $this->assertInput($xpath, 'password_confirmation', 'password');
        $this->assertInput($xpath, 'terms', 'checkbox');
        $this->assertSame(2, count($this->nodes($xpath, '//button[@data-password-toggle]')));
        $this->assertSubmitButton($xpath, 'Criar conta');
        $this->assertLink($xpath, route('login'));
        $this->assertLink($xpath, route('home'));
    }

    public function testRecuperarSenhaTemEmailEVoltaAoLogin(): void
    {
        $response = $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Recuperar senha')
            ->assertSee('Se o e-mail existir');

        $xpath = $this->xpath($response);

        $this->assertFormAction($xpath, route('password.email'));
        $this->assertInput($xpath, 'email', 'email');
        $this->assertSubmitButton($xpath, 'Enviar link de recuperação');
        $this->assertLink($xpath, route('login'));
        $this->assertLink($xpath, route('home'));
        $this->assertSame(0, count($this->nodes($xpath, '//button[@data-password-toggle]')));
    }

    public function testRedefinirSenhaRecebeTokenEExpoeAsDuasSenhas(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'token-de-teste',
            'email' => 'teste@exemplo.com',
        ]))
            ->assertOk()
            ->assertSee('Redefinir senha');

        $xpath = $this->xpath($response);

        $this->assertFormAction($xpath, route('password.store'));
        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                '//input[@type="hidden" and @name="token" and @value="token-de-teste"]'
            ))
        );
        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                '//input[@type="email" and @name="email" and @value="teste@exemplo.com" and @readonly]'
            ))
        );
        $this->assertInput($xpath, 'password', 'password');
        $this->assertInput($xpath, 'password_confirmation', 'password');
        $this->assertSame(2, count($this->nodes($xpath, '//button[@data-password-toggle]')));
        $this->assertSubmitButton($xpath, 'Redefinir senha');
        $this->assertLink($xpath, route('password.request'));
        $this->assertLink($xpath, route('home'));
    }

    public function testDashboardTemAcoesDeLinkEPaginacao(): void
    {
        $response = $this->actingAs(User::factory()->make())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Visão geral')
            ->assertSee('Mostrando 4 de 24 links');

        $xpath = $this->xpath($response);

        $response->assertSee('Anterior')->assertSee('Próxima');

        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                '//button[@type="button" and contains(normalize-space(.), "Criar link")]'
            ))
        );
        $this->assertSame(
            4,
            count($this->nodes($xpath, '//button[@type="button" and normalize-space(.)="Editar"]'))
        );
        $this->assertSame(
            4,
            count($this->nodes($xpath, '//button[@type="button" and normalize-space(.)="Estatísticas"]'))
        );
        $this->assertSame(
            4,
            count($this->nodes(
                $xpath,
                sprintf('//a[starts-with(normalize-space(.), "%s")]', url('/r/'))
            ))
        );

        foreach (['Ab3x', 'K9mP', 'Q2vN', 'Z7tR'] as $slug) {
            $this->assertLink($xpath, Link::shortUrlFor($slug));
            $this->assertSame(
                1,
                count($this->nodes(
                    $xpath,
                    sprintf('//button[@type="button" and @data-copy="%s"]', Link::shortUrlFor($slug))
                ))
            );
        }

        $this->assertSame(
            4,
            count($this->nodes(
                $xpath,
                '//button[@type="button" and @data-copy and normalize-space(.)="Copiar"]'
            ))
        );

        $this->assertSame(1, count($this->nodes($xpath, '//dialog[@id="create-link-modal"]')));
        $this->assertSame(1, count($this->nodes($xpath, '//button[@data-open-create-link]')));
        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                sprintf(
                    '//form[@id="create-link-form" and @method="POST" and @action="%s" and @hx-post="%s"]',
                    route('links.store'),
                    route('links.store'),
                )
            ))
        );

        $response->assertDontSee('encurta.link/');

        $this->assertLink($xpath, route('home'));
        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                sprintf('//form[@method="POST" and @action="%s"]', route('logout'))
            ))
        );
        $this->assertSame(
            1,
            count($this->nodes($xpath, '//form//button[@type="submit" and normalize-space(.)="Sair"]'))
        );
    }

    public function test404MostraLinkNaoEncontradoComSaidasParaHomeECadastro(): void
    {
        $response = $this->get(route('preview.404'))
            ->assertNotFound()
            ->assertSee('Link não encontrado')
            ->assertSee('Ambiente temporário de validação visual');

        $xpath = $this->xpath($response);

        $this->assertLink($xpath, route('home'));
        $this->assertLink($xpath, route('register'));
    }

    public function test410MostraLinkExpiradoComSaidasParaHomeECadastro(): void
    {
        $response = $this->get(route('preview.410'))
            ->assertStatus(410)
            ->assertSee('Este link expirou')
            ->assertSee('12 de novembro de 2026');

        $xpath = $this->xpath($response);

        $this->assertLink($xpath, route('home'));
        $this->assertLink($xpath, route('register'));
    }

    public function test403MostraSemPermissaoComSaidasParaDashboardEHome(): void
    {
        $response = $this->get(route('preview.403'))
            ->assertForbidden()
            ->assertSee('Sem permissão');

        $xpath = $this->xpath($response);

        $this->assertLink($xpath, route('dashboard'));
        $this->assertLink($xpath, route('home'));
    }

    public function test500MostraErroInternoComSaidaParaHome(): void
    {
        $response = $this->get(route('preview.500'))
            ->assertStatus(500)
            ->assertSee('Algo deu errado');

        $xpath = $this->xpath($response);

        $this->assertLink($xpath, route('home'));
    }

    /**
     * @return array<int, string>
     */
    private function previewUrls(): array
    {
        return [
            route('login'),
            route('register'),
            route('password.request'),
            route('password.reset', ['token' => 'preview-token']),
            route('dashboard'),
            route('preview.404'),
            route('preview.410'),
            route('preview.403'),
            route('preview.500'),
        ];
    }

    /**
     * @param TestResponse<Response> $response
     */
    private function xpath(TestResponse $response): DOMXPath
    {
        $dom = new DOMDocument();

        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML((string) $response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $this->assertTrue($loaded, 'A resposta não contém HTML suficiente para ser analisada.');

        return new DOMXPath($dom);
    }

    private function assertLink(DOMXPath $xpath, string $url): void
    {
        $query = sprintf('//a[@href="%s"]', $url);

        $this->assertGreaterThanOrEqual(
            1,
            count($this->nodes($xpath, $query)),
            sprintf('A página deveria conter um link para %s.', $url),
        );
    }

    private function assertFormAction(DOMXPath $xpath, string $action): void
    {
        $this->assertSame(
            1,
            count($this->nodes(
                $xpath,
                sprintf('//form[@method="POST" and @action="%s"]', $action)
            )),
            sprintf('A página deveria conter um formulário POST para %s.', $action),
        );
        $this->assertSame(1, count($this->nodes($xpath, '//form//input[@name="_token"]')));
    }

    private function assertInput(DOMXPath $xpath, string $name, string $type): void
    {
        $query = sprintf('//input[@name="%s" and @type="%s"]', $name, $type);

        $this->assertSame(
            1,
            count($this->nodes($xpath, $query)),
            sprintf('A página deveria conter um input "%s" do tipo "%s".', $name, $type),
        );
    }

    private function assertSubmitButton(DOMXPath $xpath, string $label): void
    {
        $query = sprintf('//form//button[@type="submit" and normalize-space(.)="%s"]', $label);

        $this->assertSame(
            1,
            count($this->nodes($xpath, $query)),
            sprintf('A página deveria conter o botão de submissão "%s".', $label),
        );
    }

    /**
     * @return array<int, DOMNode>
     */
    private function nodes(DOMXPath $xpath, string $query): array
    {
        $result = $xpath->query($query);

        if ($result === false) {
            $this->fail(sprintf('A expressão XPath é inválida: %s', $query));
        }

        $nodes = [];

        foreach ($result as $node) {
            if ($node instanceof DOMNode) {
                $nodes[] = $node;
            }
        }

        return $nodes;
    }
}
