<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnswerRequest;
use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
  
    public function store(AnswerRequest $request)
    {
        if ($request->user()->can('answer-create')) {

            $answer = new Answer();
            $answer->fill($request->all());
            $answer->save();

            return statusResponse(200,"Thêm mới thành công!");
        }
        return statusResponse(401,"Bạn không có quyền truy cập");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnswerRequest $request)
    {
        if ($request->user()->can('answer-edit')) {

            $answer = Answer::findOrFail($request->id);
            $answer->fill($request->all());
            $answer->save();
            return statusResponse(200,"Cập nhật thành công!");
        }
        return statusResponse(401,"Bạn không có quyền truy cập");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        if ($request->user()->can('answer-delete')) {
            $answer = Answer::findOrFail($id);
            Answer::destroy($answer->id);
            return statusResponse(200,"Xóa đáp án thành công!");
        }
        return statusResponse(401,"Bạn không có quyền truy cập");
    }
}
