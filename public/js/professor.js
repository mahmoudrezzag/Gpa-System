/**
 * Professor Dashboard Logic
 */

$(document).ready(function() {
    const semesterSelect = $('#semesterSelect');
    const courseSelect = $('#courseSelect');
    const gradeTableContainer = $('#gradeTableContainer');
    const studentGradeList = $('#studentGradeList');
    const noCourseSelected = $('#noCourseSelected');
    const courseTitle = $('#courseTitle');
    const saveGradesBtn = $('#saveGradesBtn');

    // Load courses when semester changes
    semesterSelect.on('change', function() {
        const semesterId = $(this).val();
        if (!semesterId) return;

        $.get('api/grades.php', { action: 'get_courses', semester_id: semesterId }, function(data) {
            courseSelect.empty();
            courseSelect.append('<option value="">Select a course...</option>');
            data.forEach(course => {
                courseSelect.append(`<option value="${course.id}">${course.code} - ${course.name}</option>`);
            });
        });
    });

    // Load students when course changes
    courseSelect.on('change', function() {
        const courseId = $(this).val();
        const semesterId = semesterSelect.val();
        const selectedText = $("#courseSelect option:selected").text();

        if (!courseId) {
            gradeTableContainer.addClass('d-none');
            noCourseSelected.removeClass('d-none');
            return;
        }

        $.get('api/grades.php', { action: 'get_students', course_id: courseId, semester_id: semesterId }, function(data) {
            courseTitle.text(selectedText);
            studentGradeList.empty();
            
            data.forEach(student => {
                const gradeValue = student.grade !== null ? student.grade : '';
                studentGradeList.append(`
                    <tr>
                        <td class="px-4 body">${student.student_name}</td>
                        <td class="text-center">
                            <input type="number" step="0.01" min="0" max="4" 
                                   class="form-control search-input text-center mx-auto student-grade-input" 
                                   style="width: 100px;"
                                   data-student-id="${student.student_id}" 
                                   value="${gradeValue}">
                        </td>
                    </tr>
                `);
            });

            gradeTableContainer.removeClass('d-none');
            noCourseSelected.addClass('d-none');
        }).fail(function(xhr) {
            alert("Error loading students: " + xhr.responseText);
        });
    });

    // Save grades
    saveGradesBtn.on('click', function() {
        const courseId = courseSelect.val();
        const semesterId = semesterSelect.val();
        const grades = {};

        $('.student-grade-input').each(function() {
            const studentId = $(this).data('student-id');
            const value = $(this).val();
            grades[studentId] = value;
        });

        $(this).prop('disabled', true).text('Saving...');

        $.ajax({
            url: 'api/grades.php?action=save_grades',
            method: 'POST',
            data: JSON.stringify({
                course_id: courseId,
                semester_id: semesterId,
                grades: grades
            }),
            contentType: 'application/json',
            success: function(response) {
                alert('Grades saved successfully!');
            },
            error: function(xhr) {
                alert('Error saving grades: ' + xhr.responseText);
            },
            complete: function() {
                $('#saveGradesBtn').prop('disabled', false).text('Save All Grades');
            }
        });
    });

    // Initial load
    if (semesterSelect.val()) {
        semesterSelect.trigger('change');
    }
});
