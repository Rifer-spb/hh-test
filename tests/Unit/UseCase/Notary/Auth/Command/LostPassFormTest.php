<?php

namespace Tests\Unit\UseCase\Notary\Auth\Command;

use App\ReadRepository\Notary\NotaryReadRepository;
use App\UseCase\Notary\Auth\Command\LostPass\Form;
use Codeception\Test\Unit;
use PHPUnit\Framework\MockObject\MockObject;

class LostPassFormTest extends Unit
{
    private NotaryReadRepository|MockObject $users;

    protected function _before()
    {
        $this->users = $this->createMock(NotaryReadRepository::class);
    }

    public function testRequired()
    {
        $form = new Form($this->users);

        $this->assertFalse($form->validate());
        $this->assertEquals('Укажите e-mail.', $form->getErrors('email')[0]);
    }

    public function testInvalidMaxLength()
    {
        $form = new Form($this->users, [
            'email' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl. Lorem ipsum dolor sit amet.'
        ]);

        $this->assertFalse($form->validate());
        $this->assertEquals('Максимально 255 символов.', $form->getErrors('email')[0]);
    }

    public function testInvalidEmail()
    {
        $form = new Form($this->users, [
            'email' => 'invalid-email'
        ]);

        $this->assertFalse($form->validate());
        $this->assertEquals('Некорректный e-mail.', $form->getErrors('email')[0]);
    }

    public function testNotExistEmail()
    {
        $email = 'test@test.com';

        $this->users->expects($this->once())
            ->method('hasByUsername')
            ->with($email)
            ->willReturn(false);

        $form = new Form($this->users, [
            'email' => $email
        ]);

        $this->assertFalse($form->validate());
        $this->assertEquals('Пользователь с таким e-mail адресом не найден.', $form->getErrors('email')[0]);
    }

    public function testSuccess()
    {
        $email = 'test@test.com';

        $this->users->expects($this->once())
            ->method('hasByUsername')
            ->with($email)
            ->willReturn(true);

        $form = new Form($this->users, [
            'email' => $email
        ]);

        $this->assertTrue($form->validate());
        $this->assertEquals($email, $form->email);
    }
}
