<?php

namespace App\Controllers;

use App\Models\Announcement;
use App\Models\Tournament;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AnnouncementController
 * CRUD nad oznamami organizátora
 * Každý oznam je prepojený s turnajom (vzťah je 1:N)
 * Prihlasenie zatial neriesim, vsetko je dostupne pre vsetkych
 *
 * @package App\Controllers
 */
class AnnouncementController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        if(in_array($action, ['index'])) {
            return true;
        }

        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    /**
     * Read: zoznam vsetkych oznamov aj s turnajom
     */
    public function index(Request $request): Response
    {
        $announcements = Announcement::getAll(null, [], 'published_at desc');
        return $this->html(['announcements' => $announcements]);
    }

    /**
     * Create: Prazdny formular pre oznam, mame na vyber ku ktoremu turnaju priradit oznam
     */

    public function create(Request $request): Response
    {
        $announcement = new Announcement();
        $announcement->setPublishedAt(date('Y-m-d'));

        return $this->html([
            'announcement' => $announcement,
            'tournaments' => Tournament::getAll(null,[],'name'),
            'error' => null
        ], 'form');
    }

    /**
     * UPDATE: nacita oznam podla id a zobrazi ho.
     * Ak oznam neexistuje, vrati sa na zoznam.
     */
    public function edit(Request $request): Response
    {
        $announcement = Announcement::getOne($request->value('id'));
        if ($announcement === null) {
            return $this->redirect($this->url('announcement.index'));
        }
        return $this->html([
            'announcement' => $announcement,
            'tournaments' => Tournament::getAll(null,[],'name'),
            'error' => null
        ], 'form');
    }

    /**
     * CREATE a UPDATE: ulzoenie udajov z formulara.
     * Ak formular ma take id, upravi sa existujuci oznam ak nie tak sa vytvara novy
     * Po ulozeni zoznam zobrazime
     */
    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('announcement.index'));
        }

        $id = $request->post('id');
        if ($id === null || $id === '') {
            $announcement = new Announcement();
        } else {
            $announcement = Announcement::getOne($id);
            if ($announcement === null) {
                return $this->redirect($this->url('announcement.index'));
            }
        }
        //Pre istotu trim funkcia kebyze dame medzery navyse
        $announcement->setTournamentId((int)$request->post('tournament_id'));
        $announcement->setTitle(trim((string)$request->post('title')));
        $announcement->setContent(trim((string)$request->post('content')));
        $announcement->setPublishedAt((string)$request->post('published_at'));


        //Kontrola
        $error = null;
        if ($announcement->getTitle() === '' || $announcement->getContent() === ''
            || $announcement->getPublishedAt() === '') {
            $error = 'Vyplň všetky polia.';
        } elseif (Tournament::getOne($announcement->getTournamentId()) === null) {
            $error = 'Vyber existujúci turnaj.';
        }

        if ($error !== null) {
            return $this->html([
                'announcement' => $announcement,
                'tournaments' => Tournament::getAll(null, [], 'name'),
                'error' => $error,
            ], 'form');
        }
        $announcement->save();
        return $this->redirect($this->url('announcement.index'));
    }

    /**
     * DELETE: vymazeme oznam podla id len cez post
     */
    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $announcement = Announcement::getOne($request->post('id'));
            if ($announcement !== null) {
                $announcement->delete();
            }
        }
        return $this->redirect($this->url('announcement.index'));
    }
}
