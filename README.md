# Content Api

### Publish Customization

```
php artisan vendor:publish --provider=Edzhub\ContentSdk\ContentSdkServiceProvider
```

### Please place this in env file

```
ZSL_CONTENT_MANAGER_TOKEN=<yourtoken>
```

if you have admin access to create users

```
ZSL_CONTENT_ADMIN_TOKEN=<youradmintoken>
```

if you have whitelisted domain

```
ZSL_CONTENT_URL=<yourwhitelisteddomain>/api
```

### Usage

```php
use Edzhub\ContentSdk\ContentSdk;

$client = new ContentSdk();

// Set the token if not set in the environment
$client->setToken('token from db');

// Create a User
$user = $client->createUser(name: $name,email: $email,password: $password);

// Get Sub Users
$subUsers = $client->getSubUsers();

// Create a Sub User
$subUser = $client->createSubUser(userName: $userName, userType: $userType);

// Get Classes
$classes = $client->getClasses(subUserId: $subUserId|null);

// Get Subjects
$subjects = $client->getSubjects(class_id: $classId);

// Get Chapters
$chapters = $client->getChapters(class_id: $classId,subject_id: $subjectId);

// Get Topics
$topics = $client->getTopics(chapter_id: $chapterId, language_id: $languageId|null, subUserId:$subUserId|null);

// Get Activities
$activities = $client->getActivities(topic_id: $topicId);

// Get Questions.
$questions = $client->getQuestions(activity_id: $activity_id, language_id: languageId|null, per_page: 10);

// Get Challenges.
$challenges = $client->getChallenges(activity_id: $activity_id, language_id: $languageId|null, subUserId: $subUserId|null);

// Get Signed URL for an activity
$signedUrl = $client->getSignedUrl(activity_id: $activityId);

// Get Signed URL for an chapter references
$signedUrl = $client->getSignedUrlForChapterReference(chapter_id: $chapter_id);

// Get Signed URL for description.
$signedUrl = $client->getDescriptionSignedLink(description_id: $description_id);

// Get Signed URL for instruction.
$signedUrl = $client->getInstructionSignedLink(instructor_id: $instructor_id);

// Get Signed URL for observation.
$signedUrl = $client->getObservationSignedLink(observation_id: $observation_id);

// Get Signed URL for autopilot.
$signedUrl = $client->getAutopilotSignedLink(autopilotId: $autopilotId);

// Get Signed URL for challenge.
$signedUrl = $client->getChallengeSignedLink(challengeId: $challengeId, subUserId: $subUserId|null);

// Get Quiz Result.
$result = $client->attemptQuiz(subUserId: $subUserId, classId: $classId, activityId:$activityId, answers: $answers);

// Bulk Attempt Quiz for multiple students.
$result = $client->attemptQuizBulk(classId: $classId, activityId: $activityId, students: $students);

// Get Tickets.
$tickets = $client->getTickets(classId: $classId, subUserId: $subUserid);

// Get Quiz Performance Report.
$report = $client->getQuizPerformance(classId: $classId, chapterId: $chapterId);

// or with filter array:
$report = $client->getQuizPerformance(['classes_id' => $classId, 'chapter_id' => $chapterId, 'topic_id' => $topicId]);

// Unlock Activity.
$result = $client->unlockActivity(subUserId: $subUserId, activityId: $activityId)

// Deletes User.
$result = $client->deleteUser(string $id);

// Delete Sub-User.
$result = $client->deleteSubUser(string $id);

// Updates class access for user.
$result = $client->updateUserClassAccess(string $userId, array $classes);

// Updates class access for Sub User.
$result = $client->updateSubUserClassAccess(string $userId, array $classes);

// Assign subuser to the class.
$result = $client->assignClass(string $classId, string $subUserId, string $hasFullAccess)

// Remove subuser to the class.
$result = $client->removeClass(string $classId, string $subUserId);

// Record performance.
$result = $client->recordActivityPerformance(string $classId, string $subUserId, string $activityId);

// Get XP.
$result = $client->getXp(string $classId, string $subUserId);
```
