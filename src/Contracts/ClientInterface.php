<?php

declare(strict_types=1);

namespace Petersons\D2L\Contracts;

use Illuminate\Support\Collection;
use Petersons\D2L\DTO\BrightspaceDataSet\BrightspaceDataSetReportInfo;
use Petersons\D2L\DTO\BrightspaceDataSet\DataSetReportInfo;
use Petersons\D2L\DTO\BrightspaceDataSet\PagedBrightspaceDataSetReportInfo;
use Petersons\D2L\DTO\ContentCompletions\ContentTopicCompletion;
use Petersons\D2L\DTO\ContentCompletions\ContentTopicCompletionUpdate;
use Petersons\D2L\DTO\ContentObject\ContentObject;
use Petersons\D2L\DTO\ContentObject\Module;
use Petersons\D2L\DTO\DataExport\CreateExportJobData;
use Petersons\D2L\DTO\DataExport\DataSetData;
use Petersons\D2L\DTO\DataExport\ExportJobData;
use Petersons\D2L\DTO\Enrollment\CreateEnrollment;
use Petersons\D2L\DTO\Enrollment\CreateSectionEnrollment;
use Petersons\D2L\DTO\Enrollment\Enrollment;
use Petersons\D2L\DTO\Enrollment\OrganizationUnitUser;
use Petersons\D2L\DTO\Grade\GradeObject;
use Petersons\D2L\DTO\Grade\GradeObjectCategory;
use Petersons\D2L\DTO\Grade\GradeValue;
use Petersons\D2L\DTO\Grade\IncomingGradeValue;
use Petersons\D2L\DTO\Grade\UserGradeValue;
use Petersons\D2L\DTO\Guid;
use Petersons\D2L\DTO\Organization\OrganizationInfo;
use Petersons\D2L\DTO\Organization\OrgUnit;
use Petersons\D2L\DTO\Organization\OrgUnitProperties;
use Petersons\D2L\DTO\Quiz\Quiz;
use Petersons\D2L\DTO\Quiz\QuizListPage;
use Petersons\D2L\DTO\Quiz\QuizQuestion;
use Petersons\D2L\DTO\Quiz\QuizQuestionListPage;
use Petersons\D2L\DTO\Quiz\QuizSpecialAccessRule;
use Petersons\D2L\DTO\Quiz\QuizSpecialAccessUserRule;
use Petersons\D2L\DTO\Section\Section;
use Petersons\D2L\DTO\User\CreateUser;
use Petersons\D2L\DTO\User\UpdateUser;
use Petersons\D2L\DTO\User\UserAttributes;
use Petersons\D2L\DTO\User\UserData;
use Petersons\D2L\Exceptions\ApiException;

interface ClientInterface
{
    public const string D2L_DATETIME_FORMAT = "Y-m-d\TH:i:s.v\Z";

    public const string GUID_OK = 'OK';
    public const string GUID_EXPIRED = 'EXPIRED';
    public const string GUID_INVALID = 'INVALID_GUID';
    public const string GUID_ERROR = 'ERROR';
    public const string GUID_UNKNOWN_VERSION = 'UNKNOWN_VERSION';
    public const string GUID_INVALID_DATA = 'INVALID_DATA';
    public const string GUID_NO_DB_CONNECTION = 'NO_DB_CONNECTION';

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#get--d2l-api-lp-(version)-users-(userId)
     * @throws ApiException
     */
    public function getUserById(int $userId): UserData;

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#get--d2l-api-lp-(version)-users-
     * @throws ApiException
     */
    public function getUserByOrgDefinedId(string $orgDefinedId): UserData;

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#get--d2l-api-lp-(version)-users-
     * @throws ApiException
     */
    public function getUserByEmail(string $email): UserData;

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#post--d2l-api-lp-(version)-users-
     * @throws ApiException
     */
    public function createUser(CreateUser $createUser): UserData;

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#put--d2l-api-lp-(version)-users-(userId)
     * @throws ApiException
     */
    public function updateUser(UpdateUser $updateUser): UserData;

    /**
     * @link https://docs.valence.desire2learn.com/res/user.html#delete--d2l-api-lp-(version)-users-(userId)
     * @throws ApiException
     */
    public function deleteUser(int $userId): void;

    /**
     * @link https://docs.valence.desire2learn.com/res/enroll.html#post--d2l-api-lp-(version)-enrollments-
     * @throws ApiException
     */
    public function enrollUser(CreateEnrollment $createEnrollment): Enrollment;

    /**
     * @link https://docs.valence.desire2learn.com/res/enroll.html#post--d2l-api-lp-(version)-(orgUnitId)-sections-(sectionId)-enrollments-
     * @throws ApiException
     */
    public function enrollUserInASection(CreateSectionEnrollment $createSectionEnrollment): void;

    /**
     * @link https://petersons.brightspace.com/d2l/guids/D2L.Guid.2.asmx?op=GenerateExpiringGuid
     * @throws ApiException
     */
    public function generateExpiringGuid(string $orgDefinedId): Guid;

    /**
     * @link https://petersons.brightspace.com/d2l/guids/D2L.Guid.2.asmx?op=ValidateGuid
     * @throws ApiException
     */
    public function validateGuid(Guid $guid, string $orgDefinedId): bool;

    /**
     * @link https://docs.valence.desire2learn.com/res/dataExport.html#get--d2l-api-lp-(version)-dataExport-bds
     * @throws ApiException
     * @return Collection<DataSetReportInfo>
     */
    public function getBrightspaceDataExportList(): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/dataExport.html#get--d2l-api-lp-(version)-dataExport-bds
     * @throws ApiException
     */
    public function getBrightspaceDataExportItems(int $page = 1, int $pageSize = 100): PagedBrightspaceDataSetReportInfo;

    /**
     * @link https://docs.valence.desire2learn.com/res/dataExport.html#get--d2l-api-lp-(version)-dataExport-bds
     * @throws ApiException
     */
    public function findBrightspaceDataExportItemByName(string $name): BrightspaceDataSetReportInfo|null;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)
     * @throws ApiException
     */
    public function getQuizById(int $orgUnitId, int $quizId): Quiz;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-
     * @throws ApiException
     */
    public function quizzesList(int $orgUnitId, string|null $bookmark = null): QuizListPage;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-
     * @return Collection<Quiz>
     */
    public function getQuizzesForAnOrganizationUnit(int $orgUnitId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-questions-
     * @throws ApiException
     */
    public function quizQuestionsList(int $orgUnitId, int $quizId, string|null $bookmark = null): QuizQuestionListPage;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-questions-
     * @return Collection<QuizQuestion>
     */
    public function getQuizQuestionsForAQuiz(int $orgUnitId, int $quizId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-questions-
     * @throws ApiException
     * @return Collection<OrganizationUnitUser>
     */
    public function getEnrolledUsersForAnOrganizationUnit(int $orgUnitId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/grade.html#put--d2l-api-le-(version)-(orgUnitId)-grades-(gradeObjectId)-values-(userId)
     * @throws ApiException
     */
    public function updateGradeValueForUser(IncomingGradeValue $incomingGradeValue, int $orgUnitId, int $gradeObjectId, int $userId, string $bearerToken): void;

    /**
     * Retrieve every user's grade value for a grade object, following D2L's paging to the last page.
     * Only Numeric, PassFail and SelectBox grade objects are supported; D2L answers 400 for any other type.
     * @link https://docs.valence.desire2learn.com/res/grade.html#get--d2l-api-le-(version)-(orgUnitId)-grades-(gradeObjectId)-values-
     * @param  bool|null                  $isGraded   true for graded users only, false for ungraded users only, null for all
     * @param  string|null                $searchText only users whose first or last name contains this text
     * @param  string|null                $sort       firstname, lastname, grade or lastmodified, prefixed with "-" for descending
     * @param  int|null                   $pageSize   users fetched per request, up to 200 (D2L defaults to 20)
     * @throws ApiException
     * @return Collection<UserGradeValue>
     */
    public function getGradeValuesForAGradeObject(
        int $orgUnitId,
        int $gradeObjectId,
        bool|null $isGraded = null,
        string|null $searchText = null,
        string|null $sort = null,
        int|null $pageSize = null,
    ): Collection;

    /**
     * Retrieve a user's grade value for a grade object.
     * For a user who has not been graded, D2L answers 404 or, for a computable grade object, may return a
     * default value whose points are null.
     * @link https://docs.valence.desire2learn.com/res/grade.html#get--d2l-api-le-(version)-(orgUnitId)-grades-(gradeObjectId)-values-(userId)
     * @throws ApiException
     */
    public function getGradeValueForUser(int $orgUnitId, int $gradeObjectId, int $userId): GradeValue;

    /**
     * Retrieve a grade object for an org unit.
     * @link https://docs.valence.desire2learn.com/res/grade.html#get--d2l-api-le-(version)-(orgUnitId)-grades-(gradeObjectId)
     * @throws ApiException
     */
    public function getGradeObject(int $orgUnitId, int $gradeObjectId): GradeObject;

    /**
     * @link https://docs.valence.desire2learn.com/res/orgunit.html#get--d2l-api-lp-(version)-organization-info
     * @throws ApiException
     */
    public function getOrganizationInfo(): OrganizationInfo;

    /**
     * @link https://docs.valence.desire2learn.com/res/orgunit.html#get--d2l-api-lp-(version)-orgstructure-
     * @throws ApiException
     * @return Collection<OrgUnitProperties>
     */
    public function getOrganizationStructure(): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/orgunit.html#get--d2l-api-lp-(version)-orgstructure-(orgUnitId)-descendants-paged-
     * @throws ApiException
     * @return Collection<OrgUnit>
     */
    public function getDescendentUnitsForAnOrganizationUnit(int $orgUnitId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/grade.html#get--d2l-api-le-(version)-(orgUnitId)-grades-categories-
     * @throws ApiException
     * @return Collection<GradeObjectCategory>
     */
    public function getGradeCategoriesForAnOrganizationUnit(int $orgUnitId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/dataExport.html#get--d2l-api-lp-(version)-dataExport-list
     * @throws ApiException
     * @return Collection<DataSetData>
     */
    public function getDataExportList(): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/dataExport.html#post--d2l-api-lp-(version)-dataExport-create
     * @throws ApiException
     */
    public function createDataExport(CreateExportJobData $createExportJobData): ExportJobData;

    /**
     * @link https://docs.valence.desire2learn.com/res/content.html#get--d2l-api-le-(version)-(orgUnitId)-content-root-
     * @throws ApiException
     * @return Collection<Module>
     */
    public function getRootModulesForAnOrganizationUnit(int $orgUnitId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/content.html#get--d2l-api-le-(version)-(orgUnitId)-content-modules-(moduleId)-structure-
     * @throws ApiException
     * @return Collection<ContentObject>
     */
    public function getModuleStructureForAnOrganizationUnit(int $orgUnitId, int $moduleId): Collection;

    /**
     * @link https://docs.valence.desire2learn.com/res/content.html#put--d2l-api-le-(version)-(orgUnitId)-content-topics-(topicId)-completions-users-(userId)
     * @throws ApiException
     */
    public function updateContentTopicCompletion(ContentTopicCompletionUpdate $updateContentTopicCompletion, int $orgUnitId, int $topicId, int $userId): void;

    /**
     * Retrieve a user's completion of a content topic.
     * @link https://docs.valence.desire2learn.com/res/content.html#get--d2l-api-le-(version)-(orgUnitId)-content-topics-(topicId)-completions-users-(userId)
     * @throws ApiException
     */
    public function getContentTopicCompletion(int $orgUnitId, int $topicId, int $userId): ContentTopicCompletion;

    /**
     * Retrieve all the sections for a provided org unit.
     * @link https://docs.valence.desire2learn.com/res/enroll.html#get--d2l-api-lp-(version)-(orgUnitId)-sections-
     * @throws ApiException
     * @return Collection<Section>
     */
    public function getSectionsForOrganizationUnit(int $orgUnitId): Collection;

    /**
     * Retrieve the course image for a course offering.
     * @link https://docs.valence.desire2learn.com/res/course.html#get--d2l-api-lp-(version)-courses-(orgUnitId)-image
     * @throws ApiException
     */
    public function getCourseImage(int $orgUnitId, int|null $widthInPixels = null, int|null $heightInPixels = null): string;

    /**
     * Retrieve the contents of a file in an org unit's content space.
     * @link https://docs.valence.desire2learn.com/res/course.html#get--d2l-api-lp-(version)-(orgUnitId)-managefiles-file
     * @param  string       $path path to the file relative to the org unit's root path, with or without a leading slash, e.g. /topic1/topic1.html
     * @throws ApiException
     */
    public function getCourseFile(int $orgUnitId, string $path): string;

    /**
     * Retrieve a user's special access rule for a quiz.
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-specialaccess-(userId)
     * @throws ApiException
     */
    public function getQuizSpecialAccessRule(int $orgUnitId, int $quizId, int $userId): QuizSpecialAccessRule;

    /**
     * Retrieve every user's special access rule for a quiz, following D2L's paging to the last page.
     * @link https://docs.valence.desire2learn.com/res/quiz.html#get--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-specialaccess-
     * @throws ApiException
     * @return Collection<QuizSpecialAccessUserRule>
     */
    public function getQuizSpecialAccessRules(int $orgUnitId, int $quizId): Collection;

    /**
     * Create or update a user's special access rule for a quiz.
     * @link https://docs.valence.desire2learn.com/res/quiz.html#put--d2l-api-le-(version)-(orgUnitId)-quizzes-(quizId)-specialaccess-(userId)
     * @throws ApiException
     */
    public function updateQuizSpecialAccessRule(int $orgUnitId, int $quizId, int $userId, QuizSpecialAccessRule $quizSpecialAccess): void;

    /**
     * Retrieve the attributes for a single user.
     * @link https://docs.valence.desire2learn.com/res/user.html#get--d2l-api-lp-(version)-attributes-users-(userId)
     * @throws ApiException
     */
    public function getUserAttributes(int $userId): UserAttributes;

    /**
     * Update one or more attributes for a single user.
     * @link https://docs.valence.desire2learn.com/res/user.html#put--d2l-api-lp-(version)-attributes-users-(userId)
     * @throws ApiException
     */
    public function updateUserAttributes(UserAttributes $userAttributes): UserAttributes;
}
