<?php

namespace Edzhub\ContentSdk;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class ContentSdk
{
    private string $accessToken;

    public function __construct(?string $token = null, private string $version = 'v1')
    {
        $this->accessToken = $token ?? \config('zsl-content.MANAGER_TOKEN');
    }

    /**
     * Get the list of States.
     *
     * @throws ConnectionException
     */
    public function getStates(): PromiseInterface|Response
    {
        $token = config('zsl-content.ADMIN_TOKEN');

        return Http::withToken($token)->acceptJson()->get($this->getUrl(path: 'state'));
    }

    /**
     * Get the list of Languages
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getLanguages(): PromiseInterface|Response
    {
        $token = config('zsl-content.ADMIN_TOKEN');
        return Http::withToken($token)->acceptJson()->get($this->getUrl(path: 'language'));
    }

    /**
     * Get the list of All Classes.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getAllClasses(?string $syllabus = null, ?string $stateId = null): PromiseInterface|Response
    {
        $token = config('zsl-content.ADMIN_TOKEN');

        return Http::withToken($token)->acceptJson()->get($this->getUrl(path: 'class'), ['syllabus' => $syllabus, 'state_id' => $stateId]);
    }

    /**
     * Create a new user.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function createUser(string $name, string $email, string $passowrd, array $classes): PromiseInterface|Response
    {
        $token = config('zsl-content.ADMIN_TOKEN');

        return Http::withToken($token)->acceptJson()->post($this->getUrl(path: 'user/sdk/create'), ['name' => $name, 'email' => $email, 'password' => $passowrd, 'classes' => $classes]);
    }

    /**
     * Get the list of sub users.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getSubUsers(): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'user/subUser'));
    }

    /**
     * Create a new sub user.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function createSubUser($userName, $userType = "student"): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'user/subUser'), [
            'user_name' => $userName,
            'user_type' => $userType
        ]);
    }

    /**
     * Get the list of Classes.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getClasses(?string $subUserId = null): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'user/assigned-classes'), ["sub_user_id" => $subUserId]);
    }

    /**
     * Assign a class to a sub user.
     *
     * @param string $classId The ID of the class to assign.
     * @param string $subUserId The ID of the sub user to assign the class to.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function assignClass(string $classId, string $subUserId, string $hasFullAccess): PromiseInterface|Response
    {
        $hasFullAccess = (string)$hasFullAccess;

        if ($hasFullAccess == "") {
            $hasFullAccess = "false";
        }

        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'class/sub-user/add'), ['class_id' => $classId, 'sub_user_id' => $subUserId, 'has_full_access' => $hasFullAccess]);
    }

    /**
     * Remove a class from a sub user.
     * 
     * @param string $classId The ID of the class to remove.
     * @param string $subUserId The ID of the sub user to remove the class from.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function removeClass(string $classId, string $subUserId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'class/sub-user/remove'), ['class_id' => $classId, 'sub_user_id' => $subUserId]);
    }

    /**
     * Get the list of Subjects for a given class.
     *
     * @param string $class_id The ID of the class to get the subjects for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getSubjects($class_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'subject'), ['class_id' => $class_id]);
    }

    /**
     * Get the list of Chapters for a given class and subject.
     *
     * @param string $class_id The ID of the class to get the chapters for.
     * @param string $subject_id The ID of the subject to get the chapters for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getChapters($class_id, $subject_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'chapter'), [
            'class_id' => $class_id,
            'subject_id' => $subject_id,
        ]);
    }

    /**
     * Get the list of Topics for a given chapter.
     *
     * @param string $chapter_id The ID of the chapter to get the topics for.
     * @param string|null $language_id The ID of the language to get the topics for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getTopics($chapter_id, $language_id = null, $subUserId = null): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'topic'), ['chapter_id' => $chapter_id, 'language_id' => $language_id, 'sub_user_id' => $subUserId]);
    }

    /**
     * Get the list of Activities for a given topic.
     *
     * @param string $topic_id The ID of the topic to get the activities for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getActivities($topic_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'activity'), ['topic_id' => $topic_id]);
    }

    public function getQuestions($activity_id, $language_id = null, $per_page = 10): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/instructor/question-bank"), [
            'activity_id' => $activity_id,
            "language_id" => $language_id,
            "per_page" => $per_page,
        ]);
    }

    /**
     * Get the list of Challenges for a given activity.
     *
     * @param string $activity_id The ID of the activity to get the challenges for.
     * @param string|null $language_id The ID of the language to get the challenges for.
     * @param string|null $subUserId Optional sub-user context used for content filtering.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getChallenges($activity_id, $language_id = null, $subUserId = null): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: 'activity/challenge'), [
            'activity_id' => $activity_id,
            'language_id' => $language_id,
            'sub_user_id' => $subUserId,
        ]);
    }

    /**
     * Get Signed URL for a given activity.
     *
     * @param string $activity_id The ID of the activity to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getSignedUrl($activity_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/signed-url/{$activity_id}"));
    }

    /**
     * Get Signed URL for a given chapter.
     *
     * @param string $chapter_id The ID of the chapter to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getSignedUrlForChapterReference($chapter_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "chapter/signed-url/{$chapter_id}"));
    }


    /**
     * Get Signed URL for a given description.
     *
     * @param string $description_id The ID of the description to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getDescriptionSignedLink(string $description_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/description/signed-url/{$description_id}"));
    }

    /**
     * Get Signed URL for a given instruction.
     *
     * @param string $instruction_id The ID of the instruction to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getInstructionSignedLink(string $instruction_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/instruction/signed-url/{$instruction_id}"));
    }

    /**
     * Get Signed URL for a given observation.
     *
     * @param string $observation_id The ID of the observation to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getObservationSignedLink(string $observation_id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/observation/signed-url/{$observation_id}"));
    }

    /**
     * Get Signed URL for a given autopilot.
     *
     * @param string $autopilotId The ID of the autopilot to get the signed URL for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getAutopilotSignedLink(string $autopilotId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/autopilot/signed-url/{$autopilotId}"));
    }

    /**
     * Get Signed URL for a given challenge.
     *
     * @param string $challengeId The ID of the challenge to get the signed URL for.
     * @param string|null $subUserId Optional sub-user context used for content filtering.
     *
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getChallengeSignedLink(string $challengeId, ?string $subUserId = null): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/challenge/signed-url/{$challengeId}"), [
            'sub_user_id' => $subUserId,
        ]);
    }

    /**
     * Launch or resume a challenge session for a student and activity.
     *
     * @throws ConnectionException
     */
    public function launchChallenge(
        string $subUserId,
        string $classId,
        string $activityId,
        ?string $languageId = null,
        ?string $launchId = null,
        ?int $allowedAttempts = null,
        bool $isDemo = false
    ): PromiseInterface|Response {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'activity/challenge/launch'), array_filter([
            'sub_user_id' => $subUserId,
            'classes_id' => $classId,
            'activity_id' => $activityId,
            'language_id' => $languageId,
            'launch_id' => $launchId,
            'allowed_attempts' => $allowedAttempts,
            'is_demo' => $isDemo,
        ], fn ($val) => ! is_null($val)));
    }

    /**
     * Submit and evaluate multiple challenge answers within a launch session.
     *
     * @throws ConnectionException
     */
    public function submitChallengeBulk(string $launchId, string $subUserId, array $submissions): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'activity/challenge/submit-bulk'), [
            'launch_id' => $launchId,
            'sub_user_id' => $subUserId,
            'submissions' => $submissions,
        ]);
    }

    /**
     * Get challenge evaluation report with optional filters.
     *
     * @throws ConnectionException
     */
    public function getChallengeReport(array $filters = []): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get(
            $this->getUrl(path: 'activity/challenge/report'),
            array_filter($filters, fn ($val) => ! is_null($val))
        );
    }

    /**
     * Review a spoken challenge submission.
     *
     * @throws ConnectionException
     */
    public function reviewSpokenSubmission(string $submissionId, string $decision): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post(
            $this->getUrl(path: "activity/challenge/submission/{$submissionId}/review"),
            ['decision' => $decision]
        );
    }

    /**
     * Attempt a quiz for a given activity.
     *
     * @param string $subUserId The ID of the sub user attempting the quiz.
     * @param string $classId The ID of the class the quiz belongs to.
     * @param string $activityId The ID of the activity the quiz belongs to.
     * @param array $answers The answers to the quiz questions.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function attemptQuiz(string $subUserId, string $classId, string $activityId, array $answers): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: "activity/question-bank/attempt-quiz"), [
            'sub_user_id' => $subUserId,
            'classes_id' => $classId,
            'activity_id' => $activityId,
            'answers' => $answers,
        ]);
    }

    /**
     * Attempt a quiz in bulk for multiple students.
     *
     * @param string $classId The ID of the class the quiz belongs to.
     * @param string $activityId The ID of the activity the quiz belongs to.
     * @param array $students Array of student attempts with sub_user_id and answers.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function attemptQuizBulk(string $classId, string $activityId, array $students): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: "activity/question-bank/attempt-quiz-bulk"), [
            'classes_id' => $classId,
            'activity_id' => $activityId,
            'students' => $students,
        ]);
    }

    /**
     * Get tickets for a given class and sub user.
     *
     * @param string $classId The ID of the class to get tickets for.
     * @param string $subUserId The ID of the sub user to get tickets for.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getTickets(string $classId, string $subUserId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "activity/question-bank/get-tickets"), [
            'classes_id' => $classId,
            'sub_user_id' => $subUserId,
        ]);
    }

    /**
     * Unlock an activity for a given sub user.
     *
     * @param string $subUserId The ID of the sub user to unlock the activity for.
     * @param string $activityId The ID of the activity to unlock.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function unlockActivity(string $subUserId, string $activityId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: "activity/unlock"), [
            'sub_user_id' => $subUserId,
            'activity_id' => $activityId,
        ]);
    }

    /**
     * Get the performance of a sub-user for a specific subject.
     *
     * @param string $subUserId The ID of the sub-user.
     * @param string $classId The ID of the class.
     * @param string $subjectId The ID of the subject.
     * @return PromiseInterface|Response
     */
    public function getSubjectPerformance(string $subUserId, string $classId, string $subjectId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "learning-analytics/subject-performance"), [
            'sub_user_id' => $subUserId,
            'classes_id' => $classId,
            'subject_id' => $subjectId,
        ]);
    }

    /**
     * Get quiz performance report with optional filters for class, subject, chapter, topic, or activity.
     *
     * @param array|string|null $classId The ID of the class or array of filters.
     * @param string|null $subjectId The ID of the subject.
     * @param string|null $chapterId The ID of the chapter.
     * @param string|null $topicId The ID of the topic.
     * @param string|null $activityId The ID of the activity.
     * 
     * @return PromiseInterface|Response
     * @throws ConnectionException
     */
    public function getQuizPerformance(
        array|string|null $classId = null,
        ?string $subjectId = null,
        ?string $chapterId = null,
        ?string $topicId = null,
        ?string $activityId = null
    ): PromiseInterface|Response {
        if (is_array($classId)) {
            $params = $classId;
            if (isset($params['class_id']) && ! isset($params['classes_id'])) {
                $params['classes_id'] = $params['class_id'];
                unset($params['class_id']);
            }
        } else {
            $params = [
                'classes_id' => $classId,
                'subject_id' => $subjectId,
                'chapter_id' => $chapterId,
                'topic_id' => $topicId,
                'activity_id' => $activityId,
            ];
        }

        return Http::withToken($this->accessToken)->acceptJson()->get(
            $this->getUrl(path: "learning-analytics/quiz-performance"),
            array_filter($params, fn($val) => ! is_null($val))
        );
    }

    /**
     * Create a sub-user from the SDK.
     *
     * @param string $userName The name of the sub-user.
     * @param array $classes The classes to assign to the sub-user.
     * @return PromiseInterface|Response
     */
    public function createSubUserFromSdk($userName, $classes): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: 'user/subUser/sdk/create'), ['user_name' => $userName, "classes" => $classes]);
    }

    /**
     * Delete a user by ID.
     *
     * @param string $id The ID of the user to delete.
     * @return PromiseInterface|Response
     */
    public function deleteUser(string $id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->delete($this->getUrl(path: "user/{$id}"));
    }

    /**
     * Delete a sub-user by ID.
     *
     * @param string $id The ID of the sub-user to delete.
     * @return PromiseInterface|Response
     */
    public function deleteSubUser(string $id): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->delete($this->getUrl(path: "user/subUser/{$id}"));
    }

    /**
     * Update the access of a user to specific classes.
     * @param string $userId The ID of the user.
     * @param array $classes The classes to update access for.
     * @return PromiseInterface|Response
     */
    public function updateUserClassAccess(string $userId, array $classes): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->put($this->getUrl(path: "user/update-access/{$userId}"), ['classes' => $classes]);
    }

    /**
     * Update the access of a sub-user to specific classes.
     * @param string $subUserId The ID of the sub-user.
     * @param array $classes The classes to update access for.
     * @return PromiseInterface|Response
     */
    public function updateSubUserClassAccess(string $subUserId, array $classes): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->put($this->getUrl(path: "user/subUser/update-access/{$subUserId}"), ['classes' => $classes]);
    }

    /**
     * Get the XP of a sub-user for a specific class.
     * @param string $subUserId The ID of the sub-user.
     * @param string $classId The ID of the class.
     * @return PromiseInterface|Response
     */
    public function getXp(string $subUserId, string $classId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->get($this->getUrl(path: "user/subUser/getXp"), [
            'sub_user_id' => $subUserId,
            'classes_id' => $classId,
        ]);
    }

    /**
     * Record the performance of an activity for a sub-user.
     * @param string $subUserId The ID of the sub-user.
     * @param string $classId The ID of the class.
     * @param string $activityId The ID of the activity.
     * @return PromiseInterface|Response
     */
    public function recordActivityPerformance(string $subUserId, string $classId, string $activityId): PromiseInterface|Response
    {
        return Http::withToken($this->accessToken)->acceptJson()->post($this->getUrl(path: "activity/record-performance"), [
            'sub_user_id' => $subUserId,
            'classes_id' => $classId,
            'activity_id' => $activityId,
        ]);
    }

    /**
     * Set the access token for the SDK.
     * @param string $token The access token to set.
     * @return void
     */
    public function setToken(string $token): void
    {
        $this->accessToken = $token;
    }

    /**
     * Get the URL for the API.
     */
    private function getUrl(string $path = ''): string
    {
        $url = config('zsl-content.CONTENT_URL');
        if (! str_ends_with($url, '/')) {
            $url .= '/';
        }
        $url .= $this->version . '/';
        if ($path !== '') {
            $url .= $path;
        }

        return $url;
    }
}
