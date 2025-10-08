<?php

namespace App\Tests\Controller;

use App\Entity\Carnet;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CarnetControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $carnetRepository;
    private string $path = '/carnet/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->carnetRepository = $this->manager->getRepository(Carnet::class);

        foreach ($this->carnetRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Carnet index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'carnet[titre]' => 'Testing',
            'carnet[description]' => 'Testing',
            'carnet[isPublic]' => 'Testing',
            'carnet[auteur_id]' => 'Testing',
            'carnet[lieux]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->carnetRepository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Carnet();
        $fixture->setTitre('My Title');
        $fixture->setDescription('My Title');
        $fixture->setIsPublic('My Title');
        $fixture->setAuteur_id('My Title');
        $fixture->setLieux('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Carnet');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Carnet();
        $fixture->setTitre('Value');
        $fixture->setDescription('Value');
        $fixture->setIsPublic('Value');
        $fixture->setAuteur_id('Value');
        $fixture->setLieux('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'carnet[titre]' => 'Something New',
            'carnet[description]' => 'Something New',
            'carnet[isPublic]' => 'Something New',
            'carnet[auteur_id]' => 'Something New',
            'carnet[lieux]' => 'Something New',
        ]);

        self::assertResponseRedirects('/carnet/');

        $fixture = $this->carnetRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getTitre());
        self::assertSame('Something New', $fixture[0]->getDescription());
        self::assertSame('Something New', $fixture[0]->getIsPublic());
        self::assertSame('Something New', $fixture[0]->getAuteur_id());
        self::assertSame('Something New', $fixture[0]->getLieux());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Carnet();
        $fixture->setTitre('Value');
        $fixture->setDescription('Value');
        $fixture->setIsPublic('Value');
        $fixture->setAuteur_id('Value');
        $fixture->setLieux('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/carnet/');
        self::assertSame(0, $this->carnetRepository->count([]));
    }
}
